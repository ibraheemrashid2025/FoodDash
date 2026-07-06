from pydantic import BaseModel
from typing import List

class OrderRequest(BaseModel):
    item_id:  int
    rest_id:  int
    price:    float
    quantity: int
    fullname: str
    phone:    str
    address:  str

class CartCheckoutItem(BaseModel):
    item_id:  int
    rest_id:  int
    price:    float
    quantity: int

class CartCheckoutRequest(BaseModel):
    items:    List[CartCheckoutItem]
    fullname: str
    phone:    str
    address:  str

# --- NAYE AUTH SCHEMAS ---
class UserCreate(BaseModel):
    fullname: str
    email: str
    phone: str
    address: str
    password: str

class UserLogin(BaseModel):
    email: str
    password: str

class Token(BaseModel):
    access_token: str
    token_type: str
    user_name: str