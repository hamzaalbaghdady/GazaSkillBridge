# GazaSkillBridge API:

## Base Information

-   Base URL: /api/v1
-   Content-Type: application/json
-   Authentication: Laravel Sanctum (Bearer Tokens)
-   Response Format: Standardized JSON

## API Version: V1

📋 Response Format
All responses follow this structure:

```json
{
    "status": success|failed,
    "message": "Descriptive message",
    "data": {}, // or [] or null
    "errors": {} // only on validation errors
}
```

### PUBLIC ENDPOINTS (No Authentication)

#### 1. Authentication

**Register User**
`POST /register`

Creates a new user account.

**Request Body:**

```json
{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890",
    "gender": "male",
    "date_of_birth": "1990-01-01",
    "country_id": 1,
    "city": "New York",
    "role": "job_seeker" // or "employer"
}
```

**Response (201):**

```json
{
    "status": success,
    "message": "User Created Successfully, Verify your email now.",
    "data": {
        "user": {
            "id": 1,
            "first_name": "John",
            "last_name": "Doe",
            "phone": "(940) 572-3158",
            "email": "john@example.com",
            "status": null,
            "role": "job_seeker",
            "status": "pending"
        },
        "token": "1|abcdefgh123456789"
    }
}
```

**Error Responses:**

-   422 Validation Error

**Login User**
`POST /login`

Authenticates user and returns access token.

**Request Body:**

```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "first_name": "John",
            "last_name": "Doe",
            "email": "john@example.com",
            "role": "job_seeker"
        },
        "token": "1|abcdefgh123456789"
    }
}
```

**Error Responses:**

-   401 Invalid credentials
-   403 Account banned/suspended

#### 2. Countries Reference Data

**Get All Countries**
`GET /countries`

Returns a list of all active countries.

**Query Parameters:**

| Parameter | Type Default | Description                       |
| --------- | ------------ | --------------------------------- |
| search    | string       | - Search by name or ISO code      |
| page      | integer      | 1 Page number                     |
| per_page  | integer      | 50 Items per page (max: 100)      |
| order_by  | string       | name Sort field: name, iso2, iso3 |
| order_dir | string       | asc Sort direction: asc, desc     |
| popular   | boolean      | false Get popular countries first |

**Response (200):**

```json
{
    "success": true,
    "message": "Countries retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "United States",
            "iso2": "US",
            "iso3": "USA",
            "phone_code": "+1",
            "currency": "United States dollar",
            "currency_symbol": "$",
            "flag_emoji": "🇺🇸",
            "flag_url": "https://flagcdn.com/w40/us.png"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 50,
        "total": 250
    }
}
```

**Get Single Country**
`GET /countries/{id}`

Get detailed information about a specific country.

**URL Parameters:**

| Parameter | Type              | Description             |
| --------- | ----------------- | ----------------------- |
| id        | integer or string | Country ID or ISO2 code |

**Query Parameters:**

| Parameter        | Type    | Default | Description                |
| ---------------- | ------- | ------- | -------------------------- |
| with_timezones   | boolean | false   | Include timezones array    |
| with_coordinates | boolean | false   | Include latitude/longitude |

**Response (200):**

```json
{
    "success": true,
    "message": "Country retrieved successfully",
    "data": {
        "id": 1,
        "name": "United States",
        "iso2": "US",
        "iso3": "USA",
        "phone_code": "+1",
        "currency": "United States dollar",
        "currency_symbol": "$",
        "timezones": [
            "America/New_York",
            "America/Chicago",
            "America/Denver",
            "America/Los_Angeles"
        ],
        "latitude": 37.09024,
        "longitude": -95.712891,
        "flag_emoji": "🇺🇸",
        "flag_url": "https://flagcdn.com/w40/us.png",
        "primary_timezone": "America/New_York",
        "is_active": true
    }
}
```

**Error Responses:**

-   404 Country not found

**Get All Currencies**
`GET /countries/currencies`

Get a list of all unique currencies.

**Response (200):**

```json
{
    "success": true,
    "message": "Currencies retrieved successfully",
    "data": [
        {
            "name": "United States dollar",
            "symbol": "$",
            "countries_count": 1
        },
        {
            "name": "Euro",
            "symbol": "€",
            "countries_count": 25
        }
    ]
}
```

**Get Country Timezones**
`GET /countries/{id}/timezones`

Get timezones for a specific country.

Response (200):

```json
{
    "success": true,
    "message": "Timezones retrieved successfully",
    "data": {
        "country": "United States",
        "timezones": [
            "America/New_York",
            "America/Chicago",
            "America/Denver",
            "America/Los_Angeles"
        ]
    }
}
```

---

### PROTECTED ENDPOINTS (Require Authentication)

**Authentication Header:**

Authorization: Bearer {token}

#### 1. User Management

**Get Current User**
`GET /me`

Get authenticated user's information.

**Response (200):**

```json
{
    "success": true,
    "message": "User retrieved successfully",
    "data": {
        "id": 1,
        "first_name": "John",
        "last_name": "Doe",
        "email": "john@example.com",
        "email_verified_at": "2024-01-15T10:30:00.000000Z",
        "phone": "+1234567890",
        "phone_verified_at": null,
        "gender": "male",
        "date_of_birth": "1990-01-01",
        "country": {
            "id": 1,
            "name": "United States",
            "iso2": "US"
        },
        "city": "New York",
        "image_url": "https://example.com/image.jpg",
        "role": "job_seeker",
        "status": "active",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "profile_completion": 65
    }
}
```

**Update User**
`PUT /me/edit`

Update user's basic information.

**Request Body:**

```json
{
    "first_name": "John",
    "last_name": "Smith",
    "phone": "+1234567890",
    "gender": "male",
    "date_of_birth": "1990-01-01",
    "country_id": 1,
    "city": "Los Angeles",
    "image_url": "https://example.com/new-image.jpg"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {
        "id": 1,
        "first_name": "John",
        "last_name": "Smith",
        "phone": "+1234567890",
        "city": "Los Angeles"
    }
}
```

**Change Email**
`PATCH /me/change_email`

Change user's email address.

**Request Body:**

```json
{
    "email": "newemail@example.com",
    "password": "currentpassword123"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Email updated successfully. Please verify your new email.",
    "data": {
        "email": "newemail@example.com",
        "email_verified_at": null
    }
}
```

**Change Password**
`PATCH /me/change_password`

Change user's password.

**Request Body:**

```json
{
    "current_password": "oldpassword123",
    "password": "newpassword456",
    "password_confirmation": "newpassword456"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Password updated successfully",
    "data": null
}
```

**Delete Account**
`DELETE /me/delete`

Soft delete user account.

**Request Body:**

```json
{
    "password": "currentpassword123"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Account deleted successfully",
    "data": null
}
```

**Logout**
`POST /logout`

Invalidate current authentication token.

**Response (200):**

```json
{
    "success": true,
    "message": "Logged out successfully",
    "data": null
}
```

---

#### 2. Profile Management

**Get User Profile**
`GET /me/profile/`

Get user's profile based on their role.

**Response for Job Seeker (200):**

```json
{
    "success": true,
    "message": "Profile retrieved successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "title": "Senior Full Stack Developer",
        "bio": "Experienced developer with 5+ years...",
        "skills": [
            {
                "id": 1,
                "name": "Laravel",
                "proficiency": 5,
                "years_of_experience": 4
            }
        ],
        "languages": [
            {
                "id": 1,
                "name": "English",
                "proficiency": "native"
            }
        ],
        "educations": [],
        "experiences": [],
        "created_at": "2024-01-15T10:30:00.000000Z"
        "updated_at": "2024-01-15T10:30:00.000000Z"
    }
}
```

**Response for Employer (200):**

```json
{
    "success": true,
    "message": "Profile retrieved successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "company_name": "Tech Corp Inc.",
        "industry": "Technology",
        "website": "https://techcorp.com",
        "links": "https://techcorp.com",
        "description": "Leading tech company...",
        "created_at": "2024-01-15T10:30:00.000000Z"
        "updated_at": "2024-01-15T10:30:00.000000Z"
    }
}
```

**Update Profile**
`PUT /me/profile/update`

Update user's profile information.

**Request Body for Job Seeker:**

```json
{
    "headline": "Senior Full Stack Developer",
    "description": "Experienced developer with expertise in...",
    "hourly_rate": 60,
    "availability": "full_time",
    "resume_url": "https://example.com/resume.pdf"
}
```

**Request Body for Employer:**

````json
{
    "company_name": "Tech Solutions Ltd.",
    "company_size": "large",
    "industry": "Software Development",
    "website": "https://techsolutions.com",
    "description": "Global software development company..."
}```
**Response (200):**

```json
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {
        "headline": "Senior Full Stack Developer",
        "hourly_rate": 60
    }
}
````

---

#### 3. Skills Management

Get All Skills (Reference)
`GET /skills`

Get list of all available skills (for reference/selection).

**Query Parameters:**

| Parameter | Type    | Default | Description                           |
| --------- | ------- | ------- | ------------------------------------- |
| category  | string  | -       | Filter by category                    |
| search    | string  | -       | Search by skill name                  |
| type      | string  | -       | Filter by type: technical, soft, tool |
| popular   | boolean | false   | Get popular skills first              |

**Response (200):**

```json
{
    "success": true,
    "message": "Skills retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Laravel",
            "slug": "laravel",
            "description": "PHP framework for web artisans",
            "category": "Web Development",
            "type": "technical",
            "popularity": 95
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 50,
        "total": 200
    }
}
```

**Get User's Skills**
`GET /skills` (when authenticated)

Get skills attached to current user's profile.

**Response (200):**

```json
{
    "success": true,
    "message": "Skills retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Laravel",
            "proficiency": 5,
            "years_of_experience": 4,
            "attached_at": "2024-01-15T10:30:00.000000Z"
        }
    ]
}
```

**Attach Skill to Profile**
`POST /skills/attach`

Add a skill to user's profile.

**Request Body:**

```json
{
    "skill_id": 1,
    "proficiency": 4,
    "years_of_experience": 3
}
```

**Response (201):**

```json
{
    "success": true,
    "message": "Skill attached successfully",
    "data": {
        "id": 1,
        "name": "Laravel",
        "proficiency": 4,
        "years_of_experience": 3
    }
}
```

**Detach Skill from Profile**
`DELETE /skills/{id}/detach`

Remove a skill from user's profile.

**Response (200):**

```json
{
    "success": true,
    "message": "Skill detached successfully",
    "data": null
}
```

**Update Skill Proficiency**
`PATCH /skills/{id}/proficiency/update`

Update proficiency level for a skill.

**Request Body:**

```json
{
    "proficiency": 5,
    "years_of_experience": 5
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Skill proficiency updated successfully",
    "data": {
        "proficiency": 5,
        "years_of_experience": 5
    }
}
```

#### 4. Languages Management

**Get All Languages** (Reference)
`GET /languages`

Get list of all available languages.

**Query Parameters:**

| Parameter | Type    | Default | Description                  |
| --------- | ------- | ------- | ---------------------------- |
| search    | string  | -       | Search by language name      |
| active    | boolean | true    | Filter active languages only |

**Response (200):**

```json
{
    "success": true,
    "message": "Languages retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "English",
            "native_name": "English",
            "code": "eng",
            "iso2": "en",
            "direction": "ltr"
        }
    ]
}
```

**Get User's Languages**
`GET /languages` (when authenticated)

Get languages attached to current user's profile.

**Response (200):**

```json
{
    "success": true,
    "message": "Languages retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "English",
            "proficiency": "native",
            "attached_at": "2024-01-15T10:30:00.000000Z"
        }
    ]
}
```

**Attach Language to Profile**
`POST /languages/attach`

Add a language to user's profile.

**Request Body:**

```json
{
    "language_id": 1,
    "proficiency": "fluent"
}
```

**Response (201):**

```json
{
    "success": true,
    "message": "Language attached successfully",
    "data": {
        "id": 1,
        "name": "English",
        "proficiency": "fluent"
    }
}
```

**Detach Language from Profile**
`DELETE /languages/{id}/detach`

Remove a language from user's profile.

**Response (200):**

```json
{
    "success": true,
    "message": "Language detached successfully",
    "data": null
}
```

**Update Language Proficiency**
`PATCH /languages/{id}/proficiency/update`

Update proficiency level for a language.

**Request Body:**

```json
{
    "proficiency": "native"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Language proficiency updated successfully",
    "data": {
        "proficiency": "native"
    }
}
```

---

#### 5. Education Management

**Get User's Education**
`GET /educations`

Get education history for current user.

**Response (200):**

```json
{
    "success": true,
    "message": "Education retrieved successfully",
    "data": [
        {
            "id": 1,
            "institution": "Harvard University",
            "degree": "Bachelor of Science",
            "field_of_study": "Computer Science",
            "start_date": "2015-09-01",
            "end_date": "2019-06-01",
            "grade": "3.8",
            "description": "Focused on software engineering...",
            "certificate_url": "https://example.com/certificate.pdf",
            "created_at": "2024-01-15T10:30:00.000000Z"
        }
    ]
}
```

**Create Education Record**
`POST /educations`

Add new education record.

**Request Body:**

```json
{
    "institution": "Harvard University",
    "degree": "Bachelor of Science",
    "field_of_study": "Computer Science",
    "start_date": "2015-09-01",
    "end_date": "2019-06-01",
    "grade": "3.8",
    "description": "Focused on software engineering..."
}
```

**Response (201):**

```json
{
    "success": true,
    "message": "Education record created successfully",
    "data": {
        "id": 1,
        "institution": "Harvard University",
        "degree": "Bachelor of Science"
    }
}
```

**Update Education Record**
`PUT /educations/{education}`

Update education record.

**Request Body:**

```json
{
    "institution": "Harvard University",
    "degree": "Master of Science",
    "field_of_study": "Computer Science",
    "grade": "3.9"
}
```

**Response (200):**

```json
{
    "success": true,
    "message": "Education record updated successfully",
    "data": {
        "id": 1,
        "degree": "Master of Science",
        "grade": "3.9"
    }
}
```

**Upload Education Certificate**
`POST /educations/{education}`

Upload certificate file for education record.

**Request Body (multipart/form-data):**

-   text
-   certificate: [file]
    **Response (200):**

```json
{
    "success": true,
    "message": "Certificate uploaded successfully",
    "data": {
        "certificate_url": "https://example.com/certificates/abc123.pdf"
    }
}
```

**Delete Education Record**
`DELETE /educations/{education}`

Remove education record.

**Response (200):**

```json
{
    "success": true,
    "message": "Education record deleted successfully",
    "data": null
}
```

---

## HTTP Status Codes Summary

| Code | Description       |
| ---- | ----------------- |
| 200  | Success           |
| 201  | Created           |
| 400  | Bad Request       |
| 401  | Unauthorized      |
| 403  | Forbidden         |
| 404  | Not Found         |
| 422  | Validation Error  |
| 429  | Too Many Requests |
| 500  | Server Error      |

## Authentication Flow

1. Register → Get token
2. Include token in header: Authorization: Bearer {token}
3. Access protected endpoints
4. Logout → Token invalidated
5. Token Lifetime: Default 1 year (configurable)

## Rate Limiting

-   Public endpoints: 60 requests per minute
-   Authenticated endpoints: 120 requests per minute
-   Registration/Login: 10 requests per hour per IP

## Pagination

All list endpoints support pagination:

-   ?page=2
-   ?per_page=25
-   Default: 50 items per page
-   Response includes meta:

```json
"meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "per_page": 50,
    "to": 50,
    "total": 250
}
```

## Error Handling Examples

**Validation Error (422):**

```json
{
    "success": false,
    "message": "The given data was invalid.",
    "data": null,
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 8 characters."]
    }
}
```

**Authentication Error (401):**

```json
{
    "success": false,
    "message": "Unauthenticated.",
    "data": null
}
```

**Not Found (404):**

```json
{
    "success": false,
    "message": "Resource not found",
    "data": null
}
```

## Best Practices for Frontend

-   Store token in secure storage (HttpOnly cookies recommended)
-   Implement auto-refresh token logic
-   Handle 401 errors by redirecting to login
-   Show loading states during API calls
-   Implement retry logic for failed requests
-   Cache reference data (countries, skills, languages)

## Quick Start Examples

**Registration Flow:**

```javascript
// 1. Get countries for dropdown
const countries = await axios.get("/api/v1/countries?paginate=false");

// 2. Register user
const response = await axios.post("/api/v1/register", {
    first_name: "John",
    last_name: "Doe",
    email: "john@example.com",
    password: "password123",
    country_id: 1,
    role: "job_seeker",
});

// 3. Store token
localStorage.setItem("token", response.data.data.token);

// 4. Set Authorization header for subsequent requests
axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
```

**Complete Profile Setup:**

```javascript
// 1. Get reference data
const [skills, languages] = await Promise.all([
    axios.get("/api/v1/skills"),
    axios.get("/api/v1/languages"),
]);

// 2. Update profile
await axios.put("/api/v1/me/profile/update", {
    headline: "Senior Developer",
    hourly_rate: 50,
});

// 3. Attach skills
await axios.post("/api/v1/skills/attach", {
    skill_id: 1,
    proficiency: 5,
});

// 4. Add education
await axios.post("/api/v1/educations", {
    institution: "University",
    degree: "Bachelor",
    field_of_study: "Computer Science",
});
```

---

This comprehensive documentation covers all your current API endpoints with detailed examples, error handling, and best practices for frontend integration!
