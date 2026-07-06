from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from controllers import restaurant_controller, menu_controller, order_controller, cart_controller, auth_controller


app = FastAPI(title="FoodDash API")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

# Register routers
app.include_router(restaurant_controller.router)
app.include_router(menu_controller.router)
app.include_router(order_controller.router)
app.include_router(cart_controller.router)
app.include_router(auth_controller.router)


@app.get("/")
def root():
    return {"message": "FoodDash API is running"}