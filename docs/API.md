# Blog Platform REST API Documentation

## Base URL

`http://127.0.0.1:8000/api/v1`

## Authentication

The API uses JWT (JSON Web Token) authentication.

For protected endpoints, include:

`Authorization: Bearer YOUR_TOKEN`

## Authentication Endpoints

| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/register` | Register a user | Public |
| POST | `/login` | Login | Public |
| GET | `/me` | Get authenticated user | Protected |
| POST | `/refresh` | Refresh JWT token | Protected |
| POST | `/logout` | Logout | Protected |

## Category Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/categories` | List categories |
| GET | `/categories/{id}` | View a category |

## Post Endpoints

| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET | `/posts` | List published posts | Public |
| GET | `/posts/{id}` | View a published post | Public |
| POST | `/posts` | Create a post | Protected |
| PUT/PATCH | `/posts/{id}` | Update a post | Owner only |
| DELETE | `/posts/{id}` | Delete a post | Owner only |

### Post Filtering

- Search: `/posts?search=Laravel`
- Category: `/posts?category=technology`

## Comment Endpoints

| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/posts/{id}/comments` | Add a comment | Protected |
| DELETE | `/comments/{id}` | Delete a comment | Owner only |

## Response Format

The API returns JSON responses. Successful creation requests generally return HTTP `201`, successful retrieval requests return HTTP `200`, and validation errors return HTTP `422`.

## Testing

The Postman collection is available in `docs/api_collection.json`.

Run automated tests with:

`php artisan test`