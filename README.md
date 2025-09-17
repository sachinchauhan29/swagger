# Swagger API Documentation

This project uses Swagger (OpenAPI) for API documentation. The Swagger UI provides an interactive interface to explore and test the API endpoints.

## Accessing Swagger UI

You can access the Swagger UI by navigating to:
```
http://localhost/swagger/swagger
```

## Available Endpoints

### 1. Packcode Validation
- **Endpoint**: `POST /api/v1/packcheckapp`
- **Description**: Validates if a packcode exists and is available for use
- **Request Body**:
  ```json
  {
    "packcode": "ABC123"
  }
  ```

### 2. Add User Details
- **Endpoint**: `POST /api/v1/users_details`
- **Description**: Adds user details to the database
- **Request Body**:
  ```json
  {
    "number": "1234567890",
    "packcode": "ABC123"
  }
  ```

## Development Setup

1. **Requirements**:
   - PHP 7.4 or higher
   - CodeIgniter 3.x
   - MySQL

2. **Installation**:
   - Clone the repository
   - Configure your database settings in `application/config/database.php`
   - Make sure the `swagger.yaml` file is in the root directory

3. **Testing the API**:
   - Start your local server (e.g., XAMPP, WAMP, or `php -S localhost:8000`)
   - Access the Swagger UI at `http://localhost/swagger/swagger`
   - Use the interactive interface to test the API endpoints

## API Documentation Updates

To update the API documentation:
1. Edit the `swagger.yaml` file in the root directory
2. The Swagger UI will automatically reflect the changes when refreshed

## Troubleshooting

- If you get a "Failed to load API definition" error:
  - Make sure the `swagger.yaml` file exists in the root directory
  - Check the browser's developer console for any loading errors
  - Verify that the file permissions are set correctly

- If the API endpoints return 404 errors:
  - Make sure the routes are properly defined in `application/config/routes.php`
  - Check that the controller and method names match the routes

## License

This project is open-source and available under the [MIT License](LICENSE).
