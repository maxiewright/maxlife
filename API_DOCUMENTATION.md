# MaxLife API Documentation

## Overview

MaxLife is a Laravel-based application using Inertia.js for server-side rendering. While primarily a web application, this document outlines the API endpoints and data structures.

## Authentication

All API endpoints require authentication via Laravel Fortify. Users must be authenticated and have verified email addresses.

## Base URL

```
Production: https://your-domain.com
Development: http://localhost:8000
```

## Rate Limiting

- AI Chat: 10 requests per minute
- AI Insights: 5 requests per hour
- General API: 60 requests per minute

## Endpoints

### Goals

#### List Goals
```
GET /goals
```

**Response**: Inertia response with goals collection

#### Create Goal
```
POST /goals
```

**Request Body**:
```json
{
  "title": "Learn Laravel",
  "description": "Master Laravel framework",
  "start_date": "2026-01-01",
  "target_date": "2026-12-31",
  "priority": "high"
}
```

#### Show Goal
```
GET /goals/{id}
```

#### Update Goal
```
PUT /goals/{id}
```

#### Delete Goal
```
DELETE /goals/{id}
```

#### Duplicate Goal
```
POST /goals/{id}/duplicate
```

### Habits

#### List Habits
```
GET /habits
```

#### Create Habit
```
POST /habits
```

**Request Body**:
```json
{
  "name": "Drink Water",
  "frequency_type": "daily",
  "frequency_target": 1,
  "xp_value": 10
}
```

#### Update Habit
```
PUT /habits/{id}
```

#### Delete Habit
```
DELETE /habits/{id}
```

#### Log Habit Completion
```
POST /habits/{id}/log
```

### Tasks

#### List Tasks
```
GET /tasks
```

#### Create Task
```
POST /tasks
```

**Request Body**:
```json
{
  "title": "Complete project",
  "description": "Finish the project",
  "priority": "high",
  "due_date": "2026-01-31",
  "xp_value": 20
}
```

#### Update Task
```
PUT /tasks/{id}
```

#### Complete Task
```
POST /tasks/{id}/complete
```

#### Delete Task
```
DELETE /tasks/{id}
```

### Routines

#### List Routines
```
GET /routines
```

#### Create Routine
```
POST /routines
```

**Request Body**:
```json
{
  "name": "Morning Routine",
  "time_of_day": "morning",
  "days_of_week": ["mon", "tue", "wed", "thu", "fri"],
  "xp_value": 15
}
```

#### Update Routine
```
PUT /routines/{id}
```

#### Complete Routine
```
POST /routines/{id}/complete
```

#### Delete Routine
```
DELETE /routines/{id}
```

### Water Logging

#### Log Water Intake
```
POST /water-logs
```

**Request Body**:
```json
{
  "amount_ml": 250
}
```

### Friends

#### List Friends
```
GET /friends
```

#### Send Friend Request
```
POST /friends
```

**Request Body**:
```json
{
  "email": "friend@example.com"
}
```

#### Accept Friend Request
```
PATCH /friends/{userId}
```

#### Remove Friend
```
DELETE /friends/{userId}
```

### Achievements

#### List Achievements
```
GET /achievements
```

### Motivation

#### List Quotes
```
GET /motivation
```

#### Toggle Favorite Quote
```
POST /motivation/{quoteId}/favorite
```

### AI Coach

#### Chat with AI
```
POST /ai-coach/chat
```

**Request Body**:
```json
{
  "message": "How can I improve my habits?"
}
```

#### Get Insights
```
GET /ai-coach/insights
```

**Response**: JSON with insights text

### Reports

#### Get Reports
```
GET /reports
```

## Data Models

### Goal Resource

```json
{
  "id": 1,
  "title": "Learn Laravel",
  "description": "Master Laravel framework",
  "status": "in_progress",
  "progress_percentage": 45,
  "start_date": "2026-01-01",
  "target_date": "2026-12-31",
  "priority": "high",
  "milestones_count": 5,
  "created_at": "2026-01-01T00:00:00.000000Z",
  "updated_at": "2026-01-01T00:00:00.000000Z"
}
```

### User Stats

```json
{
  "level": 5,
  "current_xp": 250,
  "total_xp": 1250,
  "current_streak": 7,
  "longest_streak": 14
}
```

## Error Responses

### Validation Errors

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": ["The title field is required."],
    "email": ["The email must be a valid email address."]
  }
}
```

### Authorization Errors

```json
{
  "message": "You are not authorized to perform this action."
}
```

### Rate Limit Errors

```json
{
  "message": "Too many requests. Please try again later."
}
```

## Best Practices

1. Always include CSRF token in requests
2. Handle errors gracefully
3. Implement retry logic for failed requests
4. Cache responses where appropriate
5. Use pagination for large datasets
6. Validate input on client and server

