# Test Coverage Plan - MaxLife Application

## Overview

This document provides a comprehensive list of all tests required to achieve 100% (or near 100%) code coverage for the MaxLife application.

---

## 📋 TEST CHECKLIST

### Controllers (18 Controllers)

#### 1. GoalController
- [ ] `index()` - Returns user's goals with milestone count
- [ ] `index()` - Orders by sort_order and created_at
- [ ] `create()` - Returns create view
- [ ] `store()` - Creates goal with validated data
- [ ] `store()` - Validates required fields
- [ ] `store()` - Validates date constraints (target_date after start_date)
- [ ] `store()` - Validates priority enum
- [ ] `store()` - Sets default status and progress
- [ ] `store()` - Redirects to goal show page
- [ ] `show()` - Authorizes user can view goal
- [ ] `show()` - Returns 403 if unauthorized
- [ ] `show()` - Loads milestones and protocols
- [ ] `show()` - Orders milestones and protocols by sort_order
- [ ] `update()` - Authorizes user can update goal
- [ ] `update()` - Returns 403 if unauthorized
- [ ] `update()` - Validates input
- [ ] `update()` - Updates goal
- [ ] `update()` - Redirects back with success message
- [ ] `destroy()` - Authorizes user can delete goal
- [ ] `destroy()` - Returns 403 if unauthorized
- [ ] `destroy()` - Deletes goal
- [ ] `destroy()` - Redirects to goals index
- [ ] `duplicate()` - Authorizes user can view goal
- [ ] `duplicate()` - Duplicates goal with milestones
- [ ] `duplicate()` - Redirects to new goal
- [ ] `print()` - Authorizes user can view goal
- [ ] `print()` - Returns print view

#### 2. HabitController
- [ ] `index()` - Returns user's habits
- [ ] `index()` - Eager loads today's logs
- [ ] `index()` - Orders by sort_order
- [ ] `store()` - Validates required fields
- [ ] `store()` - Validates frequency_type enum
- [ ] `store()` - Validates frequency_target min value
- [ ] `store()` - Creates habit with defaults
- [ ] `store()` - Sets sort_order correctly
- [ ] `store()` - Redirects back with success
- [ ] `update()` - Authorizes user can update habit
- [ ] `update()` - Returns 403 if unauthorized
- [ ] `update()` - Validates input
- [ ] `update()` - Updates habit
- [ ] `update()` - Redirects back with success
- [ ] `destroy()` - Authorizes user can delete habit
- [ ] `destroy()` - Returns 403 if unauthorized
- [ ] `destroy()` - Deletes habit
- [ ] `destroy()` - Redirects back with success

#### 3. TaskController
- [ ] `index()` - Returns pending tasks
- [ ] `index()` - Returns today's completed tasks
- [ ] `index()` - Orders by due_date and sort_order
- [ ] `store()` - Validates required fields
- [ ] `store()` - Validates priority enum
- [ ] `store()` - Creates task with defaults
- [ ] `store()` - Sets sort_order correctly
- [ ] `store()` - Redirects back with success
- [ ] `update()` - Authorizes user can update task
- [ ] `update()` - Returns 403 if unauthorized
- [ ] `update()` - Validates input
- [ ] `update()` - Updates task
- [ ] `update()` - Redirects back with success
- [ ] `complete()` - Authorizes user can update task
- [ ] `complete()` - Returns 403 if unauthorized
- [ ] `complete()` - Marks task as completed
- [ ] `complete()` - Sets completed_at timestamp
- [ ] `complete()` - Awards XP if xp_value > 0
- [ ] `complete()` - Dispatches TaskCompleted event
- [ ] `complete()` - Toggles back to pending if already completed
- [ ] `complete()` - Clears completed_at when toggling
- [ ] `destroy()` - Authorizes user can delete task
- [ ] `destroy()` - Returns 403 if unauthorized
- [ ] `destroy()` - Deletes task
- [ ] `destroy()` - Redirects back with success

#### 4. RoutineController
- [ ] `index()` - Returns user's routines
- [ ] `index()` - Orders by sort_order
- [ ] `store()` - Validates required fields
- [ ] `store()` - Creates routine with defaults
- [ ] `store()` - Sets sort_order correctly
- [ ] `store()` - Redirects back with success
- [ ] `update()` - Authorizes user can update routine
- [ ] `update()` - Returns 403 if unauthorized
- [ ] `update()` - Validates input
- [ ] `update()` - Updates routine
- [ ] `update()` - Redirects back with success
- [ ] `destroy()` - Authorizes user can delete routine
- [ ] `destroy()` - Returns 403 if unauthorized
- [ ] `destroy()` - Deletes routine
- [ ] `destroy()` - Redirects back with success

#### 5. HabitLogController
- [ ] `store()` - Authorizes user can update habit
- [ ] `store()` - Returns 403 if unauthorized
- [ ] `store()` - Validates logged_date
- [ ] `store()` - Validates amount_ml (if applicable)
- [ ] `store()` - Creates habit log
- [ ] `store()` - Updates habit streak
- [ ] `store()` - Awards XP
- [ ] `store()` - Dispatches HabitCompleted event
- [ ] `store()` - Handles duplicate logs for same date
- [ ] `store()` - Redirects back with success

#### 6. RoutineCompletionController
- [ ] `store()` - Authorizes user can update routine
- [ ] `store()` - Returns 403 if unauthorized
- [ ] `store()` - Validates completed_date
- [ ] `store()` - Creates routine completion
- [ ] `store()` - Awards XP
- [ ] `store()` - Dispatches RoutineCompleted event
- [ ] `store()` - Handles duplicate completions for same date
- [ ] `store()` - Redirects back with success

#### 7. WaterLogController
- [ ] `store()` - Validates amount_ml
- [ ] `store()` - Validates logged_date
- [ ] `store()` - Creates water log
- [ ] `store()` - Awards XP
- [ ] `store()` - Dispatches WaterLogged event
- [ ] `store()` - Handles duplicate logs for same date
- [ ] `store()` - Redirects back with success

#### 8. MilestoneController
- [ ] `store()` - Authorizes user can update goal
- [ ] `store()` - Returns 403 if unauthorized
- [ ] `store()` - Validates required fields
- [ ] `store()` - Creates milestone
- [ ] `store()` - Sets sort_order correctly
- [ ] `store()` - Updates goal progress
- [ ] `store()` - Redirects back with success
- [ ] `update()` - Authorizes user can update goal
- [ ] `update()` - Returns 403 if unauthorized
- [ ] `update()` - Validates input
- [ ] `update()` - Updates milestone
- [ ] `update()` - Updates goal progress
- [ ] `update()` - Redirects back with success
- [ ] `destroy()` - Authorizes user can update goal
- [ ] `destroy()` - Returns 403 if unauthorized
- [ ] `destroy()` - Deletes milestone
- [ ] `destroy()` - Updates goal progress
- [ ] `destroy()` - Redirects back with success

#### 9. ProtocolController
- [ ] `store()` - Authorizes user can update goal
- [ ] `store()` - Returns 403 if unauthorized
- [ ] `store()` - Validates required fields
- [ ] `store()` - Creates protocol
- [ ] `store()` - Sets sort_order correctly
- [ ] `store()` - Redirects back with success
- [ ] `update()` - Authorizes user can update goal
- [ ] `update()` - Returns 403 if unauthorized
- [ ] `update()` - Validates input
- [ ] `update()` - Updates protocol
- [ ] `update()` - Redirects back with success
- [ ] `destroy()` - Authorizes user can update goal
- [ ] `destroy()` - Returns 403 if unauthorized
- [ ] `destroy()` - Deletes protocol
- [ ] `destroy()` - Redirects back with success

#### 10. FriendController
- [ ] `index()` - Returns user's friends
- [ ] `index()` - Returns pending friend requests
- [ ] `index()` - Eager loads user relationship
- [ ] `store()` - Validates email exists
- [ ] `store()` - Prevents adding self as friend
- [ ] `store()` - Prevents duplicate friend requests
- [ ] `store()` - Sends friend request
- [ ] `store()` - Returns error if email doesn't exist
- [ ] `store()` - Returns error if trying to add self
- [ ] `store()` - Redirects back with success
- [ ] `update()` - Accepts friend request
- [ ] `update()` - Validates request exists
- [ ] `update()` - Updates friendship status
- [ ] `update()` - Redirects back with success
- [ ] `destroy()` - Removes friend or declines request
- [ ] `destroy()` - Validates friendship exists
- [ ] `destroy()` - Deletes friendship
- [ ] `destroy()` - Redirects back with success

#### 11. AchievementController
- [ ] `index()` - Returns user's achievements
- [ ] `index()` - Returns all available achievements
- [ ] `index()` - Shows unlock status

#### 12. MotivationController
- [ ] `index()` - Returns motivation quotes
- [ ] `index()` - Returns daily quote
- [ ] `toggleFavorite()` - Toggles favorite status
- [ ] `toggleFavorite()` - Adds to favorites if not favorited
- [ ] `toggleFavorite()` - Removes from favorites if favorited

#### 13. ReportController
- [ ] `index()` - Returns report data
- [ ] `index()` - Calculates statistics correctly
- [ ] `index()` - Handles date ranges

#### 14. AICoachController
- [ ] `index()` - Returns chat view
- [ ] `index()` - Loads recent messages
- [ ] `chat()` - Validates message input
- [ ] `chat()` - Saves user message
- [ ] `chat()` - Calls AI service
- [ ] `chat()` - Saves AI response
- [ ] `chat()` - Handles API errors gracefully
- [ ] `chat()` - Returns error on API failure
- [ ] `chat()` - Handles rate limiting
- [ ] `insights()` - Generates insights
- [ ] `insights()` - Returns JSON response
- [ ] `insights()` - Handles API errors

#### 15. Settings/ProfileController
- [ ] `show()` - Returns profile view
- [ ] `update()` - Validates input
- [ ] `update()` - Updates profile
- [ ] `update()` - Handles avatar upload
- [ ] `update()` - Validates avatar size/type
- [ ] `update()` - Redirects back with success
- [ ] `destroy()` - Deletes user account
- [ ] `destroy()` - Validates password
- [ ] `destroy()` - Logs out user after deletion

#### 16. Settings/PasswordController
- [ ] `update()` - Validates current password
- [ ] `update()` - Validates new password
- [ ] `update()` - Updates password
- [ ] `update()` - Returns error if current password incorrect
- [ ] `update()` - Redirects back with success

#### 17. Settings/TwoFactorAuthenticationController
- [ ] `show()` - Returns 2FA setup view
- [ ] `store()` - Enables 2FA
- [ ] `store()` - Validates confirmation code
- [ ] `destroy()` - Disables 2FA
- [ ] `destroy()` - Validates password

#### 18. Dashboard Route (web.php)
- [ ] Returns dashboard view
- [ ] Creates stats if missing
- [ ] Returns gamification data
- [ ] Returns water log data
- [ ] Returns habit completion data
- [ ] Returns task data
- [ ] Returns routine completion data
- [ ] Returns daily quote
- [ ] Returns AI messages

---

### Services (6 Services)

#### 1. GamificationService
- [ ] `awardXp()` - Creates stats if missing
- [ ] `awardXp()` - Increments total_xp
- [ ] `awardXp()` - Increments current_xp
- [ ] `awardXp()` - Calls checkLevelUp
- [ ] `checkLevelUp()` - Returns null if no stats
- [ ] `checkLevelUp()` - Calculates level correctly for levels 1-10
- [ ] `checkLevelUp()` - Calculates level correctly for levels 11-25
- [ ] `checkLevelUp()` - Calculates level correctly for levels 26-50
- [ ] `checkLevelUp()` - Calculates level correctly for levels 51+
- [ ] `checkLevelUp()` - Handles multiple level ups
- [ ] `checkLevelUp()` - Saves stats after level up
- [ ] `checkLevelUp()` - Returns new level if leveled up
- [ ] `checkLevelUp()` - Returns null if no level up
- [ ] `xpForNextLevel()` - Returns correct XP for level 1-10
- [ ] `xpForNextLevel()` - Returns correct XP for level 11-25
- [ ] `xpForNextLevel()` - Returns correct XP for level 26-50
- [ ] `xpForNextLevel()` - Returns correct XP for level 51+
- [ ] `calculateLevel()` - Calculates level from total XP
- [ ] `calculateLevel()` - Handles edge cases (0 XP, negative XP)

#### 2. AchievementService
- [ ] `checkAchievements()` - Gets achievements for trigger type
- [ ] `checkAchievements()` - Excludes already unlocked achievements
- [ ] `checkAchievements()` - Calls checkRequirement for each
- [ ] `checkAchievements()` - Unlocks achievement if requirement met
- [ ] `checkRequirement()` - Handles habit_completed type
- [ ] `checkRequirement()` - Handles tasks_completed type
- [ ] `checkRequirement()` - Handles early_routine_completion type
- [ ] `checkRequirement()` - Handles water_streak type
- [ ] `checkRequirement()` - Returns false for unknown type
- [ ] `checkEarlyRoutine()` - Implements logic correctly
- [ ] `checkWaterStreak()` - Implements logic correctly
- [ ] `unlock()` - Attaches achievement to user
- [ ] `unlock()` - Sets unlocked_at timestamp
- [ ] `unlock()` - Dispatches AchievementUnlocked event
- [ ] `unlock()` - Awards XP if xp_reward > 0

#### 3. GoalService
- [ ] `calculateProgress()` - Calculates milestone-based progress
- [ ] `calculateProgress()` - Handles 0 milestones
- [ ] `calculateProgress()` - Handles all milestones completed
- [ ] `calculateProgress()` - Updates goal progress_percentage
- [ ] `duplicateGoal()` - Creates new goal
- [ ] `duplicateGoal()` - Copies goal attributes
- [ ] `duplicateGoal()` - Resets status to not_started
- [ ] `duplicateGoal()` - Duplicates milestones
- [ ] `duplicateGoal()` - Duplicates protocols (if applicable)
- [ ] `duplicateGoal()` - Sets correct user_id

#### 4. FriendService
- [ ] `getFriends()` - Returns accepted friendships
- [ ] `getFriends()` - Eager loads user relationship
- [ ] `sendRequest()` - Creates friendship with pending status
- [ ] `sendRequest()` - Prevents duplicate requests
- [ ] `sendRequest()` - Handles existing friendship
- [ ] `acceptRequest()` - Updates friendship status to accepted
- [ ] `acceptRequest()` - Validates request exists
- [ ] `acceptRequest()` - Returns error if request doesn't exist
- [ ] `declineRequest()` - Deletes friendship
- [ ] `removeFriend()` - Deletes friendship

#### 5. AICoachService
- [ ] `chat()` - Saves user message
- [ ] `chat()` - Builds context correctly
- [ ] `chat()` - Retrieves message history
- [ ] `chat()` - Constructs messages array
- [ ] `chat()` - Calls OpenAI API
- [ ] `chat()` - Handles API errors
- [ ] `chat()` - Saves AI response
- [ ] `chat()` - Returns AI message
- [ ] `generateInsights()` - Builds context
- [ ] `generateInsights()` - Calls OpenAI API
- [ ] `generateInsights()` - Handles API errors
- [ ] `generateInsights()` - Returns insights
- [ ] `buildContext()` - Includes user name
- [ ] `buildContext()` - Includes level and XP
- [ ] `buildContext()` - Includes active habits

#### 6. MotivationService
- [ ] `getDailyQuote()` - Returns quote for today
- [ ] `getDailyQuote()` - Caches quote for day
- [ ] `getDailyQuote()` - Returns different quote each day
- [ ] `getDailyQuote()` - Handles no quotes available

---

### Models (21 Models)

#### 1. User
- [ ] `stats()` relationship
- [ ] `waterSettings()` relationship
- [ ] `motivationSettings()` relationship
- [ ] `achievements()` relationship
- [ ] `goals()` relationship
- [ ] `routines()` relationship
- [ ] `habits()` relationship
- [ ] `tasks()` relationship
- [ ] `workouts()` relationship
- [ ] `favoriteQuotes()` relationship
- [ ] `waterLogs()` relationship
- [ ] `friendships()` relationship
- [ ] `pendingFriendRequests()` relationship
- [ ] `aiChatMessages()` relationship

#### 2. Goal
- [ ] `user()` relationship
- [ ] `milestones()` relationship
- [ ] `protocols()` relationship
- [ ] `category()` relationship (if exists)

#### 3. Habit
- [ ] `user()` relationship
- [ ] `logs()` relationship
- [ ] Streak calculation methods

#### 4. Task
- [ ] `user()` relationship
- [ ] `category()` relationship (if exists)

#### 5. Routine
- [ ] `user()` relationship
- [ ] `completions()` relationship

#### 6. Achievement
- [ ] `users()` relationship

#### 7. All Other Models
- [ ] All relationships
- [ ] All scopes (if any)
- [ ] All accessors/mutators

---

### Policies (5 Policies)

#### 1. GoalPolicy
- [ ] `viewAny()` - Returns true for authenticated users
- [ ] `view()` - Returns true if user owns goal
- [ ] `view()` - Returns false if user doesn't own goal
- [ ] `create()` - Returns true for authenticated users
- [ ] `update()` - Returns true if user owns goal
- [ ] `update()` - Returns false if user doesn't own goal
- [ ] `delete()` - Returns true if user owns goal
- [ ] `delete()` - Returns false if user doesn't own goal

#### 2. HabitPolicy
- [ ] `viewAny()` - Returns true for authenticated users
- [ ] `view()` - Returns true if user owns habit
- [ ] `view()` - Returns false if user doesn't own habit
- [ ] `create()` - Returns true for authenticated users
- [ ] `update()` - Returns true if user owns habit
- [ ] `update()` - Returns false if user doesn't own habit
- [ ] `delete()` - Returns true if user owns habit
- [ ] `delete()` - Returns false if user doesn't own habit

#### 3. TaskPolicy
- [ ] `viewAny()` - Returns true for authenticated users
- [ ] `view()` - Returns true if user owns task
- [ ] `view()` - Returns false if user doesn't own task
- [ ] `create()` - Returns true for authenticated users
- [ ] `update()` - Returns true if user owns task
- [ ] `update()` - Returns false if user doesn't own task
- [ ] `delete()` - Returns true if user owns task
- [ ] `delete()` - Returns false if user doesn't own task

#### 4. RoutinePolicy
- [ ] `viewAny()` - Returns true for authenticated users
- [ ] `view()` - Returns true if user owns routine
- [ ] `view()` - Returns false if user doesn't own routine
- [ ] `create()` - Returns true for authenticated users
- [ ] `update()` - Returns true if user owns routine
- [ ] `update()` - Returns false if user doesn't own routine
- [ ] `delete()` - Returns true if user owns routine
- [ ] `delete()` - Returns false if user doesn't own routine

#### 5. GoalMilestonePolicy
- [ ] `update()` - Returns true if user owns parent goal
- [ ] `update()` - Returns false if user doesn't own parent goal
- [ ] `delete()` - Returns true if user owns parent goal
- [ ] `delete()` - Returns false if user doesn't own parent goal

---

### Form Requests (4 Requests)

#### 1. ProfileUpdateRequest
- [ ] `rules()` - Validates name required
- [ ] `rules()` - Validates email required and unique
- [ ] `rules()` - Validates avatar is image
- [ ] `rules()` - Validates avatar max size
- [ ] `rules()` - Validates bio max length
- [ ] `authorize()` - Returns true for authenticated users

#### 2. PasswordUpdateRequest
- [ ] `rules()` - Validates current_password required
- [ ] `rules()` - Validates current_password matches
- [ ] `rules()` - Validates password required
- [ ] `rules()` - Validates password confirmation
- [ ] `rules()` - Validates password strength
- [ ] `authorize()` - Returns true for authenticated users

#### 3. ProfileDeleteRequest
- [ ] `rules()` - Validates password required
- [ ] `rules()` - Validates password matches
- [ ] `authorize()` - Returns true for authenticated users

#### 4. TwoFactorAuthenticationRequest
- [ ] `rules()` - Validates code required
- [ ] `rules()` - Validates code format
- [ ] `authorize()` - Returns true for authenticated users

---

### Events & Listeners

#### Events
- [ ] `HabitCompleted` - Dispatches correctly
- [ ] `RoutineCompleted` - Dispatches correctly
- [ ] `TaskCompleted` - Dispatches correctly
- [ ] `WaterLogged` - Dispatches correctly
- [ ] `AchievementUnlocked` - Dispatches correctly

#### Listeners
- [ ] `CheckAchievements` - Listens to HabitCompleted
- [ ] `CheckAchievements` - Listens to RoutineCompleted
- [ ] `CheckAchievements` - Listens to TaskCompleted
- [ ] `CheckAchievements` - Listens to WaterLogged
- [ ] `CheckAchievements` - Calls AchievementService

---

### Middleware

#### 1. HandleAppearance
- [ ] Sets appearance from cookie
- [ ] Handles missing cookie
- [ ] Handles invalid cookie value

#### 2. HandleInertiaRequests
- [ ] Shares user data
- [ ] Shares flash messages
- [ ] Shares errors

---

### Integration Tests

#### User Flows
- [ ] Complete registration flow
- [ ] Complete login flow
- [ ] Complete goal creation flow
- [ ] Complete habit tracking flow
- [ ] Complete task completion flow
- [ ] Complete routine completion flow
- [ ] Complete water logging flow
- [ ] Complete friend request flow
- [ ] Complete AI chat flow
- [ ] Complete gamification flow (task → XP → level up → achievement)

#### Error Scenarios
- [ ] Handles database errors gracefully
- [ ] Handles API errors gracefully
- [ ] Handles validation errors
- [ ] Handles authorization errors
- [ ] Handles rate limiting

---

### Browser Tests (Pest 4)

#### Critical User Journeys
- [ ] User can register and login
- [ ] User can create a goal
- [ ] User can create a habit
- [ ] User can log habit completion
- [ ] User can create a task
- [ ] User can complete a task
- [ ] User can create a routine
- [ ] User can complete a routine
- [ ] User can log water intake
- [ ] User can view achievements
- [ ] User can send friend request
- [ ] User can accept friend request
- [ ] User can chat with AI coach
- [ ] User can view dashboard

#### Form Submissions
- [ ] All forms submit correctly
- [ ] Validation errors display correctly
- [ ] Success messages display correctly
- [ ] Forms handle errors gracefully

---

## 📊 TEST STATISTICS

### Total Tests Required:
- **Controllers**: ~300+ tests
- **Services**: ~100+ tests
- **Models**: ~50+ tests
- **Policies**: ~30+ tests
- **Form Requests**: ~20+ tests
- **Events/Listeners**: ~10+ tests
- **Middleware**: ~10+ tests
- **Integration**: ~20+ tests
- **Browser**: ~20+ tests

**Total**: ~560+ tests

### Estimated Time:
- **Unit Tests**: 2-3 weeks
- **Feature Tests**: 2-3 weeks
- **Integration Tests**: 1 week
- **Browser Tests**: 1 week

**Total**: 6-8 weeks for comprehensive test coverage

---

## 🎯 PRIORITY ORDER

### Phase 1: Critical Path Tests (Week 1-2)
1. Controller authorization tests
2. Service core functionality tests
3. Policy tests
4. Form Request validation tests

### Phase 2: Business Logic Tests (Week 3-4)
1. Complete controller tests
2. Complete service tests
3. Model relationship tests
4. Event/Listener tests

### Phase 3: Integration & Browser Tests (Week 5-6)
1. User flow integration tests
2. Browser tests for critical paths
3. Error scenario tests
4. Performance tests

---

**Last Updated**: 2026-01-23
**Status**: Planning Phase
**Target Completion**: 8 weeks from start

