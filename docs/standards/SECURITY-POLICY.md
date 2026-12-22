# CIG-POS - Política de Seguridad

## 1. Principios

- Defense in depth (defensa en profundidad).
- Least privilege (mínimo privilegio).
- Fail secure (fallar de forma segura).
- Zero trust (confianza cero).

## 2. Controles obligatorios

### 2.1 Inyección SQL
- **SIEMPRE** usar prepared statements con PDO.
- **NUNCA** concatenar variables en queries.
- Validar tipos con `filter_var()` y casts explícitos.

### 2.2 Cross-Site Scripting (XSS)
- **SIEMPRE** escapar salida con `htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- Usar helper `e()` global para toda salida HTML.
- Content Security Policy estricto (ver cabeceras en `public/index.php`).

### 2.3 Cross-Site Request Forgery (CSRF)
- Token CSRF en cada formulario.
- Validación en cada petición POST/PUT/DELETE.
- Tokens con tiempo de vida limitado.

### 2.4 Sesiones
- `session_regenerate_id(true)` tras login.
- Cookies: `HttpOnly`, `Secure` (si HTTPS), `SameSite=Strict`.
- Timeout de inactividad configurable.

### 2.5 Autenticación
- Contraseñas con `password_hash()` (PASSWORD_ARGON2ID preferido).
- Rate limiting en login.
- Bloqueo tras N intentos fallidos.

### 2.6 Auditoría (ISO 19011 / ISO 9001)
- Tablas `*_audit` o `*_log` de solo inserción.
- Registro de: quién, qué, cuándo, desde dónde, resultado.
- Inmutabilidad garantizada a nivel de permisos de BD.

### 2.7 Cabeceras de seguridad HTTP

```
Strict-Transport-Security: max-age=31536000; includeSubDomains
Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'
X-Content-Type-Options: nosniff
X-Frame-Options: DENY
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=()
```

## 3. Manejo de vulnerabilidades

- Reportar a: security@cig-pos.local (cuando exista dominio)
- No divulgar públicamente hasta tener parche.
- Parches de seguridad siguen versión PATCH.
- Divulgación coordinada tras 90 días del parche.

## 4. Dependencias

- Cero dependencias externas en runtime (solo PHPUnit en dev).
- Auditoría manual de cualquier dependencia futura.
