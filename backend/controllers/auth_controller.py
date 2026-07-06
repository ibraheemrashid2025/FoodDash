from fastapi import APIRouter, HTTPException
import jwt
import re
import mysql.connector
import bcrypt  # Native library jo passlib ke bugs ko bypass karegi
from datetime import datetime, timedelta, timezone
from database import get_db
from schemas import UserCreate, UserLogin, Token

router = APIRouter(prefix="/auth", tags=["Authentication"])

SECRET_KEY = "ibbi_super_secret_fyp_key" 
ALGORITHM = "HS256"
ACCESS_TOKEN_EXPIRE_MINUTES = 60 

# --- HELPER FUNCTIONS WITH NATIVE BCRYPT & JWT ---

def get_password_hash(password: str) -> str:
    # Native bcrypt string ko byte-level par safely hash karta hai
    pwd_bytes = password.encode('utf-8')[:72]
    salt = bcrypt.gensalt()
    hashed = bcrypt.hashpw(pwd_bytes, salt)
    return hashed.decode('utf-8')

def verify_password(plain_password: str, hashed_password: str) -> bool:
    try:
        pwd_bytes = plain_password.encode('utf-8')[:72]
        hashed_bytes = hashed_password.encode('utf-8')
        return bcrypt.checkpw(pwd_bytes, hashed_bytes)
    except Exception:
        return False

def create_access_token(data: dict):
    # Yeh function token generate karne ke liye zaroori hai (Jo missing tha)
    to_encode = data.copy()
    expire = datetime.now(timezone.utc) + timedelta(minutes=ACCESS_TOKEN_EXPIRE_MINUTES)
    to_encode.update({"exp": expire})
    encoded_jwt = jwt.encode(to_encode, SECRET_KEY, algorithm=ALGORITHM)
    return encoded_jwt

# --- SIGNUP ENDPOINT ---
@router.post("/signup")
def signup(user: UserCreate):
    db = get_db()
    cursor = db.cursor(dictionary=True)

    try:
        # 1. Strict Password Complexity Check
        if len(user.password) < 6:
            raise HTTPException(status_code=400, detail="Password kam se kam 6 characters ka hona chahiye!")

        if not re.search(r"[A-Za-z]", user.password) or \
           not re.search(r"[0-9]", user.password) or \
           not re.search(r"[!@#$%^&*(),.?\":{}|<>]", user.password):
            raise HTTPException(
                status_code=400, 
                detail="Password mein Letters, Numbers aur Special Characters (@,#,$...) sab mix hona chahiye!"
            )

        # 2. Email Duplication Check
        cursor.execute("SELECT UserID FROM users WHERE Email = %s", (user.email,))
        if cursor.fetchone():
            raise HTTPException(status_code=400, detail="Yeh Email pehle se registered hai!")

        # 3. Phone Duplication Check
        cursor.execute("SELECT UserID FROM users WHERE PhoneNo = %s", (user.phone,))
        if cursor.fetchone():
            raise HTTPException(status_code=400, detail="Yeh Phone Number pehle se kisi account mein istemal ho raha hai!")

        # 4. Secure Hashing and Insertion
        hashed_password = get_password_hash(user.password)
        
        cursor.execute("SELECT IFNULL(MAX(UserID), 0) AS max_id FROM users")
        user_id = cursor.fetchone()["max_id"] + 1

        cursor.execute(
            "INSERT INTO users (UserID, FullName, Email, Password, PhoneNo, DeliveryAddress) VALUES (%s, %s, %s, %s, %s, %s)",
            (user_id, user.fullname, user.email, hashed_password, user.phone, user.address)
        )
        db.commit()
        return {"success": True, "message": "Account created successfully!"}

    except mysql.connector.Error as err:
        raise HTTPException(status_code=400, detail=f"Database Error: {str(err)}")
    except HTTPException as he:
        raise he
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"System Crash Details: {str(e)}")
    finally:
        cursor.close()
        db.close()

# --- LOGIN ENDPOINT ---
@router.post("/login", response_model=Token)
def login(user: UserLogin):
    db = get_db()
    cursor = db.cursor(dictionary=True)

    try:
        # 1. Check karein ke email exist karta hai ya nahi
        cursor.execute("SELECT * FROM users WHERE LOWER(Email) = LOWER(%s)", (user.email,))
        db_user = cursor.fetchone()

        if not db_user:
            raise HTTPException(status_code=400, detail="Ghalat Email ya Password!")

        # 2. Case-Insensitive keys check
        password_key = "Password" if "Password" in db_user else "password"
        fullname_key = "FullName" if "FullName" in db_user else "fullname"
        userid_key = "UserID" if "UserID" in db_user else "userid"
        email_key = "Email" if "Email" in db_user else "email"

        db_hashed_password = db_user.get(password_key)

        # 3. Password Verification
        if not db_hashed_password or not verify_password(user.password, db_hashed_password):
            raise HTTPException(status_code=400, detail="Ghalat Email ya Password!")

        # 4. JWT Token Generation (Ab yeh perfectly chalega)
        token_data = {"sub": str(db_user[userid_key]), "email": db_user[email_key]}
        access_token = create_access_token(data=token_data)
        
        return {
            "access_token": access_token, 
            "token_type": "bearer", 
            "user_name": db_user[fullname_key]
        }

    except HTTPException as he:
        raise he
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Login Python Crash: {str(e)}")
    finally:
        cursor.close()
        db.close()