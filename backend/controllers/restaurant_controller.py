from fastapi import APIRouter, HTTPException
from database import get_db

router = APIRouter(prefix="/restaurants", tags=["Restaurants"])

@router.get("/")
def get_all_restaurants():
    db = get_db()
    cursor = db.cursor(dictionary=True)
    cursor.execute("SELECT * FROM restaurants")
    rows = cursor.fetchall()
    cursor.close()
    db.close()
    return rows

@router.get("/{restaurant_id}")
def get_restaurant(restaurant_id: int):
    db = get_db()
    cursor = db.cursor(dictionary=True)
    cursor.execute("SELECT * FROM restaurants WHERE RestaurantID = %s", (restaurant_id,))
    row = cursor.fetchone()
    cursor.close()
    db.close()
    if not row:
        raise HTTPException(status_code=404, detail="Restaurant not found")
    return row