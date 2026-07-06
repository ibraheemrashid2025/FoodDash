from fastapi import APIRouter, HTTPException
from pydantic import BaseModel
from database import get_db

router = APIRouter(prefix="/cart", tags=["Cart"])

def ensure_cart_table(cursor):
    cursor.execute("""
        CREATE TABLE IF NOT EXISTS cart (
            CartID INT NOT NULL,
            SessionID VARCHAR(128) NOT NULL,
            ItemID INT NOT NULL,
            RestaurantID INT NOT NULL,
            Quantity INT NOT NULL DEFAULT 1,
            CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
            UpdatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (CartID),
            UNIQUE KEY uq_cart_session_item (SessionID, ItemID),
            KEY idx_cart_session (SessionID),
            KEY idx_cart_item (ItemID),
            KEY idx_cart_restaurant (RestaurantID)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    """)

class AddToCartRequest(BaseModel):
    session_id: str
    item_id:    int
    rest_id:    int
    quantity:   int = 1

class UpdateCartRequest(BaseModel):
    cart_id:  int
    quantity: int

# GET cart by session
@router.get("/{session_id}")
def get_cart(session_id: str):
    db = get_db()
    cursor = db.cursor(dictionary=True)
    ensure_cart_table(cursor)
    cursor.execute("""
        SELECT c.CartID, c.SessionID, c.Quantity,
               m.ItemID, m.ItemName, m.Price, m.Category,
               r.RestaurantID, r.Name AS RestaurantName
        FROM cart c
        JOIN menuitems m ON c.ItemID = m.ItemID
        JOIN restaurants r ON c.RestaurantID = r.RestaurantID
        WHERE c.SessionID = %s
    """, (session_id,))
    items = cursor.fetchall()
    cursor.close()
    db.close()

    total = 0
    count = 0
    for item in items:
        item["Subtotal"] = round(float(item["Price"]) * item["Quantity"], 2)
        total += item["Subtotal"]
        count += item["Quantity"]

    return {"items": items, "total": round(total, 2), "count": count}

# POST add to cart
@router.post("/add")
def add_to_cart(req: AddToCartRequest):
    if req.quantity <= 0:
        raise HTTPException(status_code=400, detail="Quantity must be greater than zero")

    db = get_db()
    cursor = db.cursor(dictionary=True)
    ensure_cart_table(cursor)

    cursor.execute(
        "SELECT RestaurantID FROM menuitems WHERE ItemID = %s",
        (req.item_id,)
    )
    menu_item = cursor.fetchone()
    if not menu_item:
        cursor.close()
        db.close()
        raise HTTPException(status_code=404, detail="Menu item not found")
    if menu_item["RestaurantID"] != req.rest_id:
        cursor.close()
        db.close()
        raise HTTPException(status_code=400, detail="Menu item does not belong to this restaurant")

    # Check if item already in cart for this session
    cursor.execute(
        "SELECT CartID, Quantity FROM cart WHERE SessionID = %s AND ItemID = %s",
        (req.session_id, req.item_id)
    )
    existing = cursor.fetchone()

    if existing:
        # Update quantity
        new_qty = existing["Quantity"] + req.quantity
        cursor.execute(
            "UPDATE cart SET Quantity = %s WHERE CartID = %s",
            (new_qty, existing["CartID"])
        )
        db.commit()
        cart_id = existing["CartID"]
    else:
        # New cart item
        cursor.execute("SELECT IFNULL(MAX(CartID), 0) AS max_id FROM cart")
        cart_id = cursor.fetchone()["max_id"] + 1
        cursor.execute(
            "INSERT INTO cart (CartID, SessionID, ItemID, RestaurantID, Quantity) VALUES (%s, %s, %s, %s, %s)",
            (cart_id, req.session_id, req.item_id, req.rest_id, req.quantity)
        )
        db.commit()

    cursor.close()
    db.close()
    return {"success": True, "cart_id": cart_id}

# PUT update quantity
@router.put("/update")
def update_cart(req: UpdateCartRequest):
    db = get_db()
    cursor = db.cursor()
    ensure_cart_table(cursor)
    if req.quantity <= 0:
        cursor.execute("DELETE FROM cart WHERE CartID = %s", (req.cart_id,))
    else:
        cursor.execute(
            "UPDATE cart SET Quantity = %s WHERE CartID = %s",
            (req.quantity, req.cart_id)
        )
    db.commit()
    cursor.close()
    db.close()
    return {"success": True}

# DELETE remove item
@router.delete("/remove/{cart_id}")
def remove_from_cart(cart_id: int):
    db = get_db()
    cursor = db.cursor()
    ensure_cart_table(cursor)
    cursor.execute("DELETE FROM cart WHERE CartID = %s", (cart_id,))
    db.commit()
    cursor.close()
    db.close()
    return {"success": True}

# DELETE clear entire cart
@router.delete("/clear/{session_id}")
def clear_cart(session_id: str):
    db = get_db()
    cursor = db.cursor()
    ensure_cart_table(cursor)
    cursor.execute("DELETE FROM cart WHERE SessionID = %s", (session_id,))
    db.commit()
    cursor.close()
    db.close()
    return {"success": True}
