# Deployment Security Recommendation

## Database Credentials
- Move sensitive DB credentials out of `config/db.php` and do not commit them to version control.
- Use environment variables (e.g., via `.env` or server config) to store DB host, user, password, and database name.
- Example (using `getenv()`):

```php
$conn = new mysqli(
    getenv('DB_HOST'),
    getenv('DB_USER'),
    getenv('DB_PASS'),
    getenv('DB_NAME')
);
```

- Set these variables securely in your production environment.

## Additional Steps
- Remove any backup or test config files from the webroot.
- Restrict permissions on config files to the web server user only.
