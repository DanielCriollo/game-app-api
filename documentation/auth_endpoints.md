# Documentación de Endpoints de Autenticación

Esta documentación describe los endpoints disponibles para la autenticación de usuarios utilizando JWT.

## 1. Registro (Register)
Registra un nuevo usuario y devuelve el token JWT.

*   **Método:** `POST`
*   **URL:** `/api/auth/register`
*   **Body (JSON):**
    ```json
    {
        "name": "Nuevo Usuario",
        "email": "nuevo@example.com",
        "password": "password123",
        "password_confirmation": "password123",
        "birth_date": "1998-05-20",
        "gender": "male",
        "education_level": "professional",
        "phone": "1234567890",
        "address": "Calle Falsa 123",
        "identification_number": "1234567890"
    }
    ```
    *   **Nota:** `education_level` valores permitidos: `no_education`, `primary`, `secondary`, `technical`, `professional`.
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "access_token": "eyJ0eXAiOiJKV1QiLCJ...",
        "token_type": "bearer",
        "expires_in": 3600
    }
    ```

## 2. Login
Inicia sesión y obtiene el token JWT.

*   **Método:** `POST`
*   **URL:** `/api/auth/login`
*   **Body (JSON):**
    ```json
    {
        "email": "test@example.com",
        "password": "password123"
    }
    ```
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "access_token": "eyJ0eXAiOiJKV1QiLCJ...",
        "token_type": "bearer",
        "expires_in": 3600
    }
    ```

## 3. Recuperar Contraseña (Forgot Password)
Envía un enlace de recuperación de contraseña al correo electrónico del usuario.

*   **Método:** `POST`
*   **URL:** `/api/auth/forgot-password`
*   **Body (JSON):**
    ```json
    {
        "email": "test@example.com"
    }
    ```
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "message": "We have e-mailed your password reset link."
    }
    ```
*   **Nota:** Requiere configuración de correo en `.env`.

## 4. Restablecer Contraseña (Reset Password)
Restablece la contraseña utilizando el token recibido por correo.

*   **Método:** `POST`
*   **URL:** `/api/auth/reset-password`
*   **Body (JSON):**
    ```json
    {
        "token": "token_recibido_por_email",
        "email": "test@example.com",
        "password": "nueva_password123",
        "password_confirmation": "nueva_password123"
    }
    ```
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "message": "Your password has been reset."
    }
    ```

## 5. Obtener Usuario Actual (Me)
Obtiene los datos del usuario autenticado.

*   **Método:** `GET`
*   **URL:** `/api/auth/me`
*   **Headers:**
    *   `Authorization`: `Bearer <tu_access_token>`
*   **Body:** Ninguno
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "data": {
            "id": 1,
            "name": "Test User",
            "email": "test@example.com",
            "created_at": "...",
            "updated_at": "..."
        }
    }
    ```

## 6. Actualizar Perfil (Update Profile)
Actualiza la información del perfil del usuario autenticado (nombre, email, contraseña, fecha de nacimiento, genero, nivel educativo, telefono, direccion, numero de identificacion). Todos los campos son opcionales.

*   **Método:** `PATCH`
*   **URL:** `/api/auth/me`
*   **Headers:**
    *   `Authorization`: `Bearer <tu_access_token>`
*   **Body (JSON):**
    ```json
    {
        "name": "Nuevo Nombre",
        "email": "nuevo@example.com",
        "password": "newpassword123",
        "password_confirmation": "newpassword123",
        "birth_date": "1999-12-31",
        "gender": "female",
        "education_level": "professional",
        "phone": "0987654321",
        "address": "Avenida Siempre Viva 742",
        "identification_number": "1234567890"
    }
    ```
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "message": "Profile updated successfully",
        "data": {
            "id": 1,
            "name": "Nuevo Nombre",
            "email": "nuevo@example.com",
            "birth_date": "1999-12-31",
            "age": 26,
            "gender": "female",
            "education_level": "professional",
            "phone": "0987654321",
            "address": "Avenida Siempre Viva 742",
            "identification_number": "1234567890",
            "created_at": "...",
            "updated_at": "..."
        }
    }
    ```

## 7. Refresh Token
Renueva el token actual (invalida el anterior y devuelve uno nuevo con tiempo de vida reiniciado).

*   **Método:** `POST`
*   **URL:** `/api/auth/refresh`
*   **Headers:**
    *   `Authorization`: `Bearer <tu_access_token>`
*   **Body:** Ninguno
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "access_token": "eyJ0eXAiOiJKV1QiLCJ...",
        "token_type": "bearer",
        "expires_in": 3600
    }
    ```

## 8. Logout
Cierra la sesión e invalida el token actual.

*   **Método:** `POST`
*   **URL:** `/api/auth/logout`
*   **Headers:**
    *   `Authorization`: `Bearer <tu_access_token>`
*   **Body:** Ninguno
*   **Respuesta Exitosa (200 OK):**
    ```json
    {
        "success": true,
        "message": "Logged out successfully"
    }
    ```
