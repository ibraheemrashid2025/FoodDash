from fastapi import APIRouter, HTTPException
from schemas import OrderRequest, CartCheckoutRequest
from database import get_db

router = APIRouter(prefix="/orders", tags=["Orders"])

def get_or_create_user(cursor, db, fullname: str, phone: str, address: str):
    cursor.execute("SELECT UserID FROM users WHERE PhoneNo = %s", (phone,))
    user = cursor.fetchone()
    if user:
        user_id = user["UserID"]
        cursor.execute(
            "UPDATE users SET FullName = %s, DeliveryAddress = %s WHERE UserID = %s",
            (fullname, address, user_id)
        )
        return user_id

    cursor.execute("SELECT IFNULL(MAX(UserID), 0) AS max_id FROM users")
    user_id = cursor.fetchone()["max_id"] + 1
    cursor.execute(
        "INSERT INTO users (UserID, FullName, PhoneNo, DeliveryAddress) VALUES (%s, %s, %s, %s)",
        (user_id, fullname, phone, address)
    )
    return user_id

@router.get("/")
def get_all_orders():
    db = get_db()
    cursor = db.cursor(dictionary=True)
    cursor.execute("""
        SELECT o.OrderID, u.FullName, u.PhoneNo, r.Name AS Restaurant,
               o.TotalBill, o.OrderStatus, o.OrderDateTime
        FROM orders o
        JOIN users u ON o.UserID = u.UserID
        JOIN restaurants r ON o.RestaurantID = r.RestaurantID
        ORDER BY o.OrderID DESC
    """)
    rows = cursor.fetchall()
    cursor.close()
    db.close()
    for row in rows:
        if row.get("OrderDateTime"):
            row["OrderDateTime"] = str(row["OrderDateTime"])
    return rows

@router.post("/")
def place_order(order: OrderRequest):
    db = get_db()
    cursor = db.cursor(dictionary=True)
    calc_price = order.price * order.quantity

    user_id = get_or_create_user(cursor, db, order.fullname, order.phone, order.address)

    # 2. Order
    cursor.execute("SELECT IFNULL(MAX(OrderID), 0) AS max_id FROM orders")
    order_id = cursor.fetchone()["max_id"] + 1
    cursor.execute(
        "INSERT INTO orders (OrderID, UserID, RestaurantID, OrderStatus) VALUES (%s, %s, %s, 'Pending')",
        (order_id, user_id, order.rest_id)
    )
    db.commit()

    # 3. Order details
    cursor.execute("SELECT IFNULL(MAX(OrderDetailID), 0) AS max_id FROM orderdetails")
    detail_id = cursor.fetchone()["max_id"] + 1
    cursor.execute(
        "INSERT INTO orderdetails (OrderDetailID, OrderID, ItemID, Quantity, CalculatedPrice) VALUES (%s, %s, %s, %s, %s)",
        (detail_id, order_id, order.item_id, order.quantity, calc_price)
    )
    db.commit()
    cursor.close()
    db.close()

    return {
        "success":  True,
        "order_id": order_id,
        "user_id":  user_id,
        "total":    calc_price
    }

@router.post("/cart-checkout")
def place_cart_order(order: CartCheckoutRequest):
    if not order.items:
        raise HTTPException(status_code=400, detail="Cart is empty")

    db = get_db()
    cursor = db.cursor(dictionary=True)

    user_id = get_or_create_user(cursor, db, order.fullname, order.phone, order.address)

    grouped_items = {}
    for item in order.items:
        if item.quantity > 0:
            grouped_items.setdefault(item.rest_id, []).append(item)

    if not grouped_items:
        cursor.close()
        db.close()
        raise HTTPException(status_code=400, detail="Cart is empty")

    cursor.execute("SELECT IFNULL(MAX(OrderID), 0) AS max_id FROM orders")
    next_order_id = cursor.fetchone()["max_id"] + 1
    cursor.execute("SELECT IFNULL(MAX(OrderDetailID), 0) AS max_id FROM orderdetails")
    detail_id = cursor.fetchone()["max_id"] + 1

    total = 0
    created_orders = []
    for rest_id, items in grouped_items.items():
        order_id = next_order_id
        next_order_id += 1

        cursor.execute(
            "INSERT INTO orders (OrderID, UserID, RestaurantID, OrderStatus) VALUES (%s, %s, %s, 'Pending')",
            (order_id, user_id, rest_id)
        )

        order_total = 0
        for item in items:
            calc_price = item.price * item.quantity
            order_total += calc_price
            total += calc_price
            cursor.execute(
                "INSERT INTO orderdetails (OrderDetailID, OrderID, ItemID, Quantity, CalculatedPrice) VALUES (%s, %s, %s, %s, %s)",
                (detail_id, order_id, item.item_id, item.quantity, calc_price)
            )
            detail_id += 1

        created_orders.append({
            "order_id": order_id,
            "restaurant_id": rest_id,
            "total": order_total
        })

    db.commit()
    cursor.close()
    db.close()

    return {
        "success":  True,
        "order_id": created_orders[0]["order_id"],
        "order_ids": [created_order["order_id"] for created_order in created_orders],
        "orders": created_orders,
        "user_id":  user_id,
        "total":    total
    }
