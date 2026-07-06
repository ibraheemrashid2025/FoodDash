from fastapi import APIRouter, HTTPException
from database import get_db

router = APIRouter(prefix="/menu", tags=["Menu"])

@router.get("/{restaurant_id}")
def get_menu(restaurant_id: int):
    db = get_db()
    cursor = db.cursor(dictionary=True)

    cursor.execute("SELECT * FROM restaurants WHERE RestaurantID = %s", (restaurant_id,))
    restaurant = cursor.fetchone()
    if not restaurant:
        cursor.close()
        db.close()
        raise HTTPException(status_code=404, detail="Restaurant not found")

    cursor.execute("SELECT * FROM menuitems WHERE RestaurantID = %s", (restaurant_id,))
    items = cursor.fetchall()
    cursor.close()
    db.close()

    return {"restaurant": restaurant, "items": items}

@router.get("/item/{item_id}")
def get_item(item_id: int):
    db = get_db()
    cursor = db.cursor(dictionary=True)
    cursor.execute("SELECT * FROM menuitems WHERE ItemID = %s", (item_id,))
    item = cursor.fetchone()
    cursor.close()
    db.close()
    if not item:
        raise HTTPException(status_code=404, detail="Item not found")
    return item