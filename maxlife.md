# MaxLife - Gamified Personal Life Management App

## Project Brief

You are a **Senior Full-Stack Developer, UI/UX Expert, and Gamification Specialist**. Your task is to build **MaxLife** — a gamified personal life management Progressive Web App that helps users manage their daily routines, habits, tasks, goals, workouts, hydration, and motivation.

**This is a Laravel 12 application with Vue.js starter kit and Inertia.js already installed.** Remove any starter kit boilerplate not needed for this project (default dashboard, profile pages, etc.) but keep the authentication system.

---

## Core Philosophy

MaxLife treats life like an RPG. The user is the **hero** leveling up through consistent daily actions. Every completed task, habit streak, workout, and goal milestone earns **XP**. Users level up, unlock achievements, and maintain streaks. The app should feel rewarding, not punishing — celebrating wins rather than shaming failures.

**Design Principles:**
- Mobile-first, thumb-friendly interface
- Dark mode by default (with light/system options)
- Satisfying micro-interactions (confetti on level-up, streak animations)
- Glanceable dashboards — see today's status in 2 seconds
- Minimal taps to complete actions

---

## Tech Stack

- **Backend:** Laravel 12, SQLite (dev) / MySQL (prod)
- **Frontend:** Vue 3 (Composition API, `<script setup>`), Inertia.js
- **Styling:** Tailwind CSS 3.x
- **Icons:** Heroicons or Lucide Vue
- **Animations:** Vue Transition + CSS animations
- **Drag & Drop:** VueDraggable
- **Charts:** Chart.js or ApexCharts (for stats)
- **PWA:** Vite PWA Plugin

---

## Feature Specifications

### 1. Gamification Engine (Core System)

The gamification system underpins everything. All features feed into this.

**User Stats:**
```
- Level (1-100)
- Total XP
- Current XP (progress to next level)
- Coins (virtual currency)
- Current Streak (consecutive days with all dailies done)
- Longest Streak
- Titles/Ranks (based on level)
```

**XP System:**
| Action | XP Earned |
|--------|-----------|
| Complete a daily routine item | 10 XP |
| Complete a habit | 15 XP |
| Complete a task | 20 XP (scales with priority) |
| Complete a goal milestone | 100 XP |
| Complete an entire goal | 500 XP bonus |
| Log a workout | 50 XP |
| Hit daily water goal | 25 XP |
| Perfect day (all dailies + habits) | 100 XP bonus |
| 7-day streak | 200 XP bonus |
| 30-day streak | 1000 XP bonus |

**Level Thresholds:**
- Level 1-10: 100 XP per level
- Level 11-25: 250 XP per level
- Level 26-50: 500 XP per level
- Level 51-100: 1000 XP per level

**Titles/Ranks:**
| Level Range | Title |
|-------------|-------|
| 1-5 | Beginner |
| 6-10 | Apprentice |
| 11-20 | Warrior |
| 21-35 | Champion |
| 36-50 | Hero |
| 51-70 | Legend |
| 71-85 | Master |
| 86-99 | Grandmaster |
| 100 | MaxLife Elite |

**Achievements (Unlockables):**
- First Blood: Complete your first task
- Early Bird: Complete all morning routines before 7 AM
- Night Owl: Log activity after 10 PM
- Hydration Hero: Hit water goal 7 days straight
- Iron Will: 30-day streak
- Century: Reach Level 100
- Perfectionist: 10 perfect days
- Gym Rat: Log 50 workouts
- Goal Getter: Complete your first goal
- Visionary: Create 10 goals
- Milestone Master: Complete 50 milestones
- Long Game: Complete a goal that spans 6+ months
- (Create at least 20 achievements)

**Database Tables:**
```
user_stats
- id, user_id
- level, total_xp, current_xp
- coins
- current_streak, longest_streak
- perfect_days_count
- goals_completed_count
- created_at, updated_at

achievements
- id, name, slug, description, icon, xp_reward, coins_reward
- requirement_type, requirement_value
- created_at, updated_at

user_achievements
- id, user_id, achievement_id, unlocked_at
```

---

### 2. Goals (Long-term Planning & Progress Tracking)

Goals are the **north star** of MaxLife — larger objectives broken into milestones with deadlines. This is the evolution of the timeline feature, now deeply integrated with the task and routine systems.

**Goal Properties:**
```
goals
- id, user_id
- title (e.g., "Complete CS50", "Run a Marathon", "Launch SaaS Product")
- description: text (rich text, supports markdown)
- icon: emoji
- color: string (for visual distinction)
- status: not_started | in_progress | completed | paused | abandoned
- priority: low | medium | high
- start_date: date
- target_date: date
- completed_at: nullable datetime
- progress_percentage: int (calculated from milestones or manual)
- progress_type: milestone_based | percentage_based | task_based
- xp_reward: int (bonus XP on completion, default 500)
- is_featured: boolean (show on dashboard)
- sort_order: int
- created_at, updated_at
```

**Goal Milestones (Phases/Steps):**
```
goal_milestones
- id, goal_id
- title (e.g., "Week 2: Arrays", "Complete 10K training plan")
- description: text
- date_start: date
- date_end: date
- status: pending | in_progress | completed | skipped
- difficulty: easy | medium | hard | very_hard | boss_level
- difficulty_label: nullable string (custom label like "🔥 Boss Level")
- xp_reward: int (default 100)
- sort_order: int
- completed_at: nullable datetime
- notes: text (reflections, learnings)
- created_at, updated_at
```

**Goal Reminders/Protocols (Tips & Strategies):**
```
goal_protocols
- id, goal_id
- title (e.g., "The Nap-Time Coding Block")
- icon: emoji
- description: text
- highlight_text: nullable text (for callout boxes)
- color_theme: purple | green | pink | blue | amber
- sort_order: int
- created_at, updated_at
```

**Linking Goals to Tasks & Routines:**
```
goal_tasks (pivot table)
- id, goal_id, task_id
- milestone_id: nullable (link to specific milestone)
- created_at

goal_routines (pivot table)
- id, goal_id, routine_id
- milestone_id: nullable
- contribution_weight: int (how much this routine contributes to goal, 1-10)
- created_at

goal_habits (pivot table)
- id, goal_id, habit_id
- milestone_id: nullable
- contribution_weight: int
- created_at
```

**Goal Categories (Optional Organization):**
```
goal_categories
- id, user_id
- name (e.g., "Career", "Health", "Learning", "Financial")
- color
- icon
- sort_order
```

**UI/UX for Goals:**

**Goal List View:**
```
┌─────────────────────────────────┐
│  🎯 MY GOALS                    │
│  [+ New Goal]                   │
├─────────────────────────────────┤
│  ⭐ FEATURED                    │
│  ┌─────────────────────────────┐│
│  │ 🎓 Complete CS50            ││
│  │ ████████░░░░ 67% • 3/9 done ││
│  │ Due: Jun 30 • In Progress   ││
│  │ Next: Memory (Mar 8-28)     ││
│  └─────────────────────────────┘│
├─────────────────────────────────┤
│  📋 ALL GOALS                   │
│  [Active ▼] [By Category ▼]    │
│                                 │
│  🏃 Run a Marathon      45%    │
│  💼 Launch MVP          20%    │
│  📚 Read 24 Books       33%    │
│  🏠 Renovate Office     10%    │
└─────────────────────────────────┘
```

**Goal Detail View:**
```
┌─────────────────────────────────┐
│ ← Goals                    ⚙️   │
├─────────────────────────────────┤
│         🎓 Complete CS50        │
│     Your Path to CS Mastery     │
│                                 │
│  ████████████░░░░░ 67%         │
│  6 of 9 milestones complete     │
│                                 │
│  📅 Feb 1 - Jun 30, 2025       │
│  🏆 500 XP on completion        │
├─────────────────────────────────┤
│  MILESTONES                     │
│  ┌─────────────────────────────┐│
│  │ ✅ Arrays          Feb 1-14 ││
│  │    Week 2 • Completed       ││
│  ├─────────────────────────────┤│
│  │ ✅ Algorithms    Feb 15-Mar7││
│  │    Week 3 • Completed       ││
│  ├─────────────────────────────┤│
│  │ 🔄 Memory        Mar 8-28   ││
│  │    Week 4 • 🔥 Boss Level   ││
│  │    IN PROGRESS              ││
│  ├─────────────────────────────┤│
│  │ ⏳ Data Structures Mar29-...││
│  │    Week 5 • Challenging     ││
│  └─────────────────────────────┘│
├─────────────────────────────────┤
│  📌 PROTOCOLS & REMINDERS       │
│  ┌─────────────────────────────┐│
│  │ 1. 😴 Nap-Time Coding Block ││
│  │ 2. 🏆 TTR Reward System     ││
│  │ 3. 🐤 Rubber Duck Method    ││
│  └─────────────────────────────┘│
├─────────────────────────────────┤
│  🔗 LINKED ITEMS                │
│  • 3 tasks linked               │
│  • 2 daily routines             │
│  • 1 habit                      │
│  [Manage Links]                 │
├─────────────────────────────────┤
│  📊 PROGRESS CHART              │
│  [Weekly milestone burndown]    │
└─────────────────────────────────┘
│  [🖨️ Print View]               │
└─────────────────────────────────┘
```

**Print View:**
The print view should generate a beautiful, printable timeline exactly like the original design:
- Gradient header with goal title and subtitle
- Color-coded milestone cards with date ranges
- Difficulty badges
- Progress bar overview
- Protocol cards section
- Print-optimized CSS (proper page breaks, colors)

**Goal Creation Flow:**
1. **Basic Info:** Title, description, icon, color, category
2. **Timeline:** Start date, target date
3. **Milestones:** Add phases with dates and difficulty
4. **Protocols:** Add tips, reminders, strategies (optional)
5. **Links:** Connect existing tasks, routines, or habits (optional)
6. **Review:** Preview the goal timeline before saving

**Goal Progress Calculation:**
```php
// If milestone_based:
progress = (completed_milestones / total_milestones) * 100

// If task_based:
progress = (completed_linked_tasks / total_linked_tasks) * 100

// If percentage_based:
progress = manual_percentage (user updates directly)
```

**Goal Features:**
- **Milestone completion:** Mark milestones done, earn XP
- **Auto-progress:** Progress updates when linked tasks/routines complete
- **Milestone notes:** Add reflections after completing each milestone
- **Timeline view:** Visual Gantt-style timeline of milestones
- **Print view:** Beautiful printable version for physical reference
- **Duplicate goal:** Copy a goal structure (e.g., reuse a learning template)
- **Goal templates:** Pre-built goals (30-day fitness, learn a language, etc.)
- **Archive:** Hide completed/abandoned goals without deleting

**Dashboard Integration:**
- Featured goal shows on main dashboard with progress
- "Next milestone" reminder in upcoming section
- XP awarded when milestones/goals complete
- Achievement unlocks for goal completions

**Linking Goals to Daily Actions:**

When creating a task:
```
┌─────────────────────────────────┐
│  NEW TASK                       │
│  Title: [Study memory pointers] │
│  ...                            │
│  🎯 Link to Goal: [CS50 ▼]     │
│     └─ Milestone: [Memory ▼]    │
└─────────────────────────────────┘
```

When viewing a routine:
```
┌─────────────────────────────────┐
│  ☀️ Morning Coding Session      │
│  Daily at 6:00 AM               │
│                                 │
│  🔗 Contributes to:             │
│     🎓 CS50 (weight: 8/10)      │
└─────────────────────────────────┘
```

**Goal Statistics:**
- Total goals created
- Goals completed
- Average completion time
- Milestones completed this month
- Current active goals
- Goal completion rate

---

### 3. Dashboard (Home Screen)

The dashboard is the app's heart — a command center for today.

**Layout (Mobile-First):**
```
┌─────────────────────────────────┐
│  👋 Good morning, Max!          │
│  Level 23 Warrior • 1,450 XP    │
│  ████████████░░░ 72% to Lvl 24  │
│  🔥 14-day streak               │
├─────────────────────────────────┤
│  🎯 FEATURED GOAL               │
│  ┌─────────────────────────────┐│
│  │ 🎓 CS50 • 67% complete      ││
│  │ Next: Memory (Mar 8-28)     ││
│  │ ████████░░░░                ││
│  └─────────────────────────────┘│
├─────────────────────────────────┤
│  TODAY'S FOCUS                  │
│  ┌─────────────────────────────┐│
│  │ 📋 5/8 Routines  ████░ 63%  ││
│  │ ✅ 2/4 Habits    ██░░░ 50%  ││
│  │ 📝 3 Tasks due              ││
│  │ 💧 4/8 glasses   ████░ 50%  ││
│  └─────────────────────────────┘│
├─────────────────────────────────┤
│  QUICK ACTIONS                  │
│  [+ Task] [💧 Water] [🏋️ Log]  │
├─────────────────────────────────┤
│  💬 "Discipline is choosing     │
│  between what you want now and  │
│  what you want most."           │
├─────────────────────────────────┤
│  UPCOMING                       │
│  • 🎯 Memory milestone starts   │
│  • 2:00 PM - Team meeting       │
│  • 5:30 PM - Gym session        │
└─────────────────────────────────┘
│  [🏠] [🎯] [📋] [🏋️] [⚙️]      │ ← Bottom nav
└─────────────────────────────────┘
```

**Features:**
- Greeting changes based on time of day
- XP progress bar with level indicator
- Streak counter with fire animation when active
- Featured goal with progress (tap to expand)
- Quick stats cards showing today's progress
- Motivational quote (rotates daily or on tap)
- Quick action buttons for common tasks
- Upcoming items (milestones, tasks, events)
- Pull-to-refresh functionality

---

### 4. Routine Tracking

Daily routines are recurring items that reset each day (or on specific days).

**Routine Item Properties:**
```
routines
- id, user_id
- name (e.g., "Make bed", "Morning meditation")
- icon (emoji)
- time_of_day: morning | afternoon | evening | anytime
- days_of_week: JSON array [1,2,3,4,5] (Mon-Fri)
- reminder_time: nullable time
- xp_value: default 10
- sort_order
- is_active: boolean
- created_at, updated_at
```

**Routine Completion Log:**
```
routine_completions
- id, routine_id, user_id
- completed_at: datetime
- completed_date: date (for easy querying)
```

**UI/UX:**
- Group by time of day (Morning, Afternoon, Evening)
- Large tap targets for easy completion
- Satisfying checkmark animation on complete
- Show completion time after checking off
- Undo option for 5 seconds after completion
- "Add routine" button at bottom of each section
- Reorder via drag & drop in edit mode
- Show linked goals badge if routine contributes to a goal

**Screens:**
1. **Today's Routines** — List view grouped by time of day
2. **Manage Routines** — CRUD interface with goal linking
3. **Routine Stats** — Weekly/monthly completion rates

---

### 5. Habit Tracking

Habits are behaviors you're trying to build (or break). They have streaks and frequency goals.

**Habit Properties:**
```
habits
- id, user_id
- name (e.g., "Read for 30 minutes")
- icon (emoji)
- color (for visual distinction)
- frequency_type: daily | weekly | custom
- frequency_target: int (e.g., 5 times per week)
- frequency_days: JSON (for custom, e.g., [1,3,5] for MWF)
- reminder_time: nullable
- current_streak
- longest_streak
- xp_value: default 15
- is_positive: boolean (true = building, false = breaking)
- sort_order
- is_active
- created_at, updated_at
```

**Habit Log:**
```
habit_logs
- id, habit_id, user_id
- logged_at: datetime
- logged_date: date
- notes: nullable text
```

**UI/UX:**
- Card-based layout with habit name, streak, and progress ring
- Tap to log completion (with optional note)
- Visual streak indicator (🔥 flame with number)
- Weekly view showing which days completed
- Calendar heatmap view for monthly overview
- Streak freeze: spend coins to save a streak (1 per month free)
- Show linked goals badge if habit contributes to a goal

**Screens:**
1. **Today's Habits** — Card grid with quick-log
2. **Habit Detail** — Full stats, calendar heatmap, edit, goal links
3. **Manage Habits** — CRUD interface
4. **Habit Stats** — Overall analytics

---

### 6. Task Management

Tasks are one-off items with due dates and priorities. They can be linked to goals/milestones.

**Task Properties:**
```
tasks
- id, user_id
- title
- description: nullable text
- priority: low | medium | high | urgent
- status: pending | in_progress | completed | cancelled
- due_date: nullable date
- due_time: nullable time
- estimated_minutes: nullable int
- actual_minutes: nullable int
- xp_value: calculated from priority (low=10, med=20, high=30, urgent=50)
- completed_at: nullable datetime
- category_id: nullable foreign key
- goal_id: nullable foreign key (direct link)
- milestone_id: nullable foreign key (specific milestone)
- sort_order
- created_at, updated_at

task_categories
- id, user_id
- name (e.g., "Work", "Personal", "Health")
- color
- icon
- sort_order
```

**UI/UX:**
- Default view: Today's tasks + Overdue
- Swipe right to complete, swipe left to reschedule
- Color-coded priority indicators
- Goal badge showing linked goal (if any)
- Quick-add with natural language ("Call mom tomorrow at 3pm")
- Filters: All, Today, This Week, By Category, By Goal, Completed
- Drag to reorder within priority groups
- Subtasks support (optional, stretch goal)

**Screens:**
1. **Task Inbox** — All pending tasks, filterable
2. **Today's Tasks** — Due today + overdue
3. **Task Detail** — Full view with edit, goal linking
4. **Categories** — Manage task categories

---

### 7. Workout Tracking

Simple workout logging focused on consistency, not complex metrics.

**Workout Properties:**
```
workouts
- id, user_id
- workout_type_id: foreign key
- name: nullable (custom name override)
- duration_minutes
- intensity: light | moderate | intense
- notes: nullable text
- calories_burned: nullable int (estimated)
- logged_at: datetime
- xp_earned
- created_at, updated_at

workout_types
- id, user_id (nullable for defaults)
- name (e.g., "Strength Training", "Running", "Yoga")
- icon
- default_xp: int
- is_default: boolean
- sort_order
```

**Default Workout Types:**
- 🏋️ Strength Training
- 🏃 Running/Cardio
- 🚴 Cycling
- 🧘 Yoga/Stretching
- 🏊 Swimming
- 🥊 Combat/Martial Arts
- 🚶 Walking
- 🏠 Home Workout
- ⚽ Sports
- 🎯 Custom

**UI/UX:**
- Quick log: Select type → Duration → Intensity → Save
- Recent workouts list with quick "repeat" option
- Weekly summary: total workouts, total minutes, XP earned
- Calendar view showing workout days
- Personal records tracking (stretch goal)

**Screens:**
1. **Log Workout** — Quick entry form
2. **Workout History** — List with filters
3. **Workout Stats** — Weekly/monthly charts
4. **Manage Workout Types** — Customize list

---

### 8. Water Intake Tracker

Simple hydration tracking with reminders.

**Water Log:**
```
water_logs
- id, user_id
- amount_ml: int
- logged_at: datetime
- logged_date: date

user_water_settings
- id, user_id
- daily_goal_ml: int (default 2000)
- glass_size_ml: int (default 250)
- reminder_enabled: boolean
- reminder_interval_minutes: int (default 60)
- reminder_start_time: time
- reminder_end_time: time
```

**UI/UX:**
- Large water droplet/glass visual showing progress
- Big "+" button to add a glass
- Custom amount option (quick select: 250ml, 500ml, custom)
- Animated fill effect when logging
- Show glasses logged vs. goal (e.g., "5/8 glasses")
- Gentle reminder notifications throughout the day
- Weekly chart showing daily intake

**Dashboard Widget:**
- Circular progress indicator
- Tap to quick-add one glass
- Long-press for custom amount

---

### 9. Motivation & Reminders

Proactive motivation system to keep the user engaged.

**Quote System:**
```
motivation_quotes
- id
- quote: text
- author: nullable string
- category: general | fitness | productivity | discipline | success | goals
- is_active: boolean
```

**Seed with 50+ quality quotes across categories.**

**User Motivation Settings:**
```
user_motivation_settings
- id, user_id
- daily_quote_enabled: boolean
- daily_quote_time: time
- random_motivation_enabled: boolean
- random_motivation_frequency: int (times per day)
- preferred_categories: JSON array
```

**Features:**
- Daily quote on dashboard (changes at midnight or on tap)
- Push notification with motivational quote
- "I need motivation" button for instant quote
- Share quote functionality (copy or social share)
- Favorite quotes collection

---

### 10. Statistics & Insights

Analytics to show progress over time.

**Stats Dashboard:**
- Overall level progress
- Weekly XP earned chart
- Goal progress overview (all active goals)
- Habit completion rates (bar chart)
- Routine completion rates
- Tasks completed this week/month
- Milestones completed this week/month
- Workout frequency chart
- Water intake trends
- Streak history
- Achievement progress (X of Y unlocked)

**Time Ranges:**
- Today
- This Week
- This Month
- This Year
- All Time

---

### 11. Settings & Profile

**Profile Section:**
- Name, avatar (upload or select from defaults)
- Current level and title
- Member since date
- Total XP earned all time
- Goals completed count
- Achievements showcase (pinned achievements)

**Settings:**
- **Appearance:** Theme (Light/Dark/System)
- **Notifications:** Granular controls for each notification type
- **Goals:** Default settings for new goals
- **Daily:** Daily water goal, workout goals, etc.
- **Data:** Export data, import data, delete account
- **About:** App version, credits, feedback link

---

## Database Schema Overview

```
users (from Laravel)
├── user_stats (1:1)
├── user_achievements (1:many)
├── user_water_settings (1:1)
├── user_motivation_settings (1:1)
├── goals (1:many)
│   ├── goal_milestones (1:many)
│   ├── goal_protocols (1:many)
│   ├── goal_tasks (pivot to tasks)
│   ├── goal_routines (pivot to routines)
│   └── goal_habits (pivot to habits)
├── goal_categories (1:many)
├── routines (1:many)
│   └── routine_completions (1:many)
├── habits (1:many)
│   └── habit_logs (1:many)
├── tasks (1:many)
├── task_categories (1:many)
├── workouts (1:many)
├── workout_types (1:many, includes system defaults)
├── water_logs (1:many)
└── favorite_quotes (1:many, pivot)

achievements (system table)
motivation_quotes (system table)
workout_types (system defaults + user custom)
```

---

## UI Components to Build

**Layout Components:**
- `AppLayout.vue` — Main authenticated layout with bottom nav
- `GuestLayout.vue` — For login/register
- `BottomNav.vue` — Mobile navigation (Home, Goals, Routines, Workouts, Settings)
- `TopBar.vue` — App header with streak, XP, profile

**Common Components:**
- `ProgressRing.vue` — Circular progress indicator
- `ProgressBar.vue` — Horizontal progress bar
- `XpBar.vue` — Horizontal XP progress bar
- `StreakBadge.vue` — Animated streak counter
- `QuickAction.vue` — Reusable action button
- `StatCard.vue` — Dashboard stat cards
- `EmptyState.vue` — Friendly empty state illustrations
- `Modal.vue` — Reusable modal wrapper
- `Toast.vue` — Notification toasts
- `ConfettiExplosion.vue` — Celebration animation
- `ThemeToggle.vue` — Light/Dark/System selector
- `DifficultyBadge.vue` — Milestone difficulty indicator
- `GoalBadge.vue` — Small badge showing linked goal

**Goal Components:**
- `GoalCard.vue` — Goal summary card for list view
- `GoalProgress.vue` — Progress bar with percentage
- `MilestoneItem.vue` — Single milestone with status
- `MilestoneTimeline.vue` — Visual timeline of milestones
- `ProtocolCard.vue` — Protocol/reminder card
- `GoalPrintView.vue` — Print-optimized goal layout
- `GoalLinkSelector.vue` — Modal to link tasks/routines/habits
- `GoalTemplateSelector.vue` — Choose from goal templates

**Feature Components:**
- `RoutineItem.vue` — Single routine with checkbox
- `HabitCard.vue` — Habit with streak and progress
- `TaskItem.vue` — Task with swipe actions
- `WorkoutQuickLog.vue` — Quick workout entry
- `WaterTracker.vue` — Water intake widget
- `QuoteCard.vue` — Motivational quote display
- `AchievementBadge.vue` — Achievement display
- `LevelUpModal.vue` — Celebration on level up
- `MilestoneCompleteModal.vue` — Celebration on milestone complete

---

## Page Structure

```
resources/js/Pages/
├── Dashboard.vue
├── Auth/
│   ├── Login.vue
│   └── Register.vue
├── Goals/
│   ├── Index.vue (All goals list)
│   ├── Show.vue (Goal detail with milestones)
│   ├── Create.vue (Multi-step goal creation)
│   ├── Edit.vue (Edit goal and milestones)
│   ├── Print.vue (Print-optimized view)
│   └── Templates.vue (Browse goal templates)
├── Routines/
│   ├── Index.vue (Today's view)
│   ├── Manage.vue (CRUD)
│   └── Stats.vue
├── Habits/
│   ├── Index.vue (Today's view)
│   ├── Show.vue (Detail + stats)
│   ├── Manage.vue (CRUD)
│   └── Stats.vue
├── Tasks/
│   ├── Index.vue (Inbox)
│   ├── Today.vue
│   ├── Show.vue
│   └── Categories.vue
├── Workouts/
│   ├── Index.vue (History)
│   ├── Log.vue (Quick entry)
│   ├── Stats.vue
│   └── Types.vue (Manage types)
├── Water/
│   └── Index.vue (Tracker + history)
├── Stats/
│   └── Index.vue (Analytics dashboard)
├── Achievements/
│   └── Index.vue (All achievements)
├── Profile/
│   └── Index.vue
└── Settings/
    └── Index.vue
```

---

## API Routes Structure

```php
// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);

// Goals
Route::resource('goals', GoalController::class);
Route::get('goals/{goal}/print', [GoalController::class, 'print']);
Route::post('goals/{goal}/duplicate', [GoalController::class, 'duplicate']);
Route::post('goals/{goal}/archive', [GoalController::class, 'archive']);
Route::post('goals/{goal}/unarchive', [GoalController::class, 'unarchive']);
Route::post('goals/reorder', [GoalController::class, 'reorder']);

// Goal Milestones
Route::post('goals/{goal}/milestones', [MilestoneController::class, 'store']);
Route::put('goals/{goal}/milestones/{milestone}', [MilestoneController::class, 'update']);
Route::delete('goals/{goal}/milestones/{milestone}', [MilestoneController::class, 'destroy']);
Route::post('goals/{goal}/milestones/{milestone}/complete', [MilestoneController::class, 'complete']);
Route::post('goals/{goal}/milestones/{milestone}/uncomplete', [MilestoneController::class, 'uncomplete']);
Route::post('goals/{goal}/milestones/reorder', [MilestoneController::class, 'reorder']);

// Goal Protocols
Route::post('goals/{goal}/protocols', [ProtocolController::class, 'store']);
Route::put('goals/{goal}/protocols/{protocol}', [ProtocolController::class, 'update']);
Route::delete('goals/{goal}/protocols/{protocol}', [ProtocolController::class, 'destroy']);
Route::post('goals/{goal}/protocols/reorder', [ProtocolController::class, 'reorder']);

// Goal Linking
Route::post('goals/{goal}/link-task', [GoalLinkController::class, 'linkTask']);
Route::post('goals/{goal}/link-routine', [GoalLinkController::class, 'linkRoutine']);
Route::post('goals/{goal}/link-habit', [GoalLinkController::class, 'linkHabit']);
Route::delete('goals/{goal}/unlink-task/{task}', [GoalLinkController::class, 'unlinkTask']);
Route::delete('goals/{goal}/unlink-routine/{routine}', [GoalLinkController::class, 'unlinkRoutine']);
Route::delete('goals/{goal}/unlink-habit/{habit}', [GoalLinkController::class, 'unlinkHabit']);

// Goal Categories
Route::resource('goal-categories', GoalCategoryController::class);

// Goal Templates
Route::get('goal-templates', [GoalTemplateController::class, 'index']);
Route::post('goal-templates/{template}/use', [GoalTemplateController::class, 'use']);

// Routines
Route::resource('routines', RoutineController::class);
Route::post('routines/{routine}/complete', [RoutineController::class, 'complete']);
Route::post('routines/{routine}/uncomplete', [RoutineController::class, 'uncomplete']);
Route::post('routines/reorder', [RoutineController::class, 'reorder']);

// Habits
Route::resource('habits', HabitController::class);
Route::post('habits/{habit}/log', [HabitController::class, 'log']);
Route::delete('habits/{habit}/log/{date}', [HabitController::class, 'unlog']);
Route::post('habits/reorder', [HabitController::class, 'reorder']);

// Tasks
Route::resource('tasks', TaskController::class);
Route::post('tasks/{task}/complete', [TaskController::class, 'complete']);
Route::post('tasks/{task}/reopen', [TaskController::class, 'reopen']);
Route::post('tasks/reorder', [TaskController::class, 'reorder']);
Route::resource('task-categories', TaskCategoryController::class);

// Workouts
Route::resource('workouts', WorkoutController::class);
Route::resource('workout-types', WorkoutTypeController::class);

// Water
Route::get('water', [WaterController::class, 'index']);
Route::post('water', [WaterController::class, 'log']);
Route::delete('water/{log}', [WaterController::class, 'destroy']);
Route::put('water/settings', [WaterController::class, 'updateSettings']);

// Stats
Route::get('stats', [StatsController::class, 'index']);
Route::get('stats/{period}', [StatsController::class, 'show']); // week, month, year

// Gamification
Route::get('achievements', [AchievementController::class, 'index']);
Route::get('profile/stats', [ProfileController::class, 'stats']);

// Motivation
Route::get('quotes/daily', [QuoteController::class, 'daily']);
Route::get('quotes/random', [QuoteController::class, 'random']);
Route::post('quotes/{quote}/favorite', [QuoteController::class, 'favorite']);

// Settings
Route::get('settings', [SettingsController::class, 'index']);
Route::put('settings', [SettingsController::class, 'update']);
Route::put('settings/notifications', [SettingsController::class, 'notifications']);
Route::put('settings/appearance', [SettingsController::class, 'appearance']);
```

---

## PWA Requirements

**manifest.json:**
```json
{
  "name": "MaxLife",
  "short_name": "MaxLife",
  "description": "Gamified life management - Level up your life",
  "start_url": "/dashboard",
  "display": "standalone",
  "background_color": "#0f172a",
  "theme_color": "#6366f1",
  "icons": [
    { "src": "/icons/icon-192.png", "sizes": "192x192", "type": "image/png" },
    { "src": "/icons/icon-512.png", "sizes": "512x512", "type": "image/png" },
    { "src": "/icons/icon-maskable-512.png", "sizes": "512x512", "type": "image/png", "purpose": "maskable" }
  ]
}
```

**Service Worker:**
- Cache static assets (JS, CSS, images)
- Cache API responses for offline viewing
- Background sync for actions taken offline
- Push notification support

**Use Vite PWA Plugin** for easy setup:
```bash
npm install vite-plugin-pwa -D
```

---

## Gamification Services

Create dedicated service classes:

```php
// app/Services/GamificationService.php
class GamificationService
{
    public function awardXp(User $user, int $amount, string $reason): void;
    public function checkLevelUp(User $user): ?int; // Returns new level or null
    public function updateStreak(User $user): void;
    public function checkAchievements(User $user): array; // Returns newly unlocked
    public function calculateLevel(int $totalXp): int;
    public function xpForNextLevel(int $currentLevel): int;
}

// app/Services/GoalService.php
class GoalService
{
    public function calculateProgress(Goal $goal): int;
    public function completeMilestone(Milestone $milestone): void;
    public function checkGoalCompletion(Goal $goal): bool;
    public function getNextMilestone(Goal $goal): ?Milestone;
    public function duplicateGoal(Goal $goal): Goal;
}
```

---

## Seeders Required

1. **AchievementSeeder** — All 20+ achievements (including goal-related)
2. **MotivationQuoteSeeder** — 50+ quotes (including goal/vision category)
3. **WorkoutTypeSeeder** — Default workout types
4. **GoalTemplateSeeder** — Pre-built goal templates:
   - "Learn a Programming Language" (12 weeks)
   - "Run a 5K" (8 weeks, Couch to 5K style)
   - "Read 12 Books This Year"
   - "30-Day Fitness Challenge"
   - "Build a Side Project"
   - "Learn a New Skill" (generic)
5. **DemoUserSeeder** — Sample user with goals, habits, tasks for testing

---

## Design Tokens (Tailwind)

```javascript
// tailwind.config.js extend
colors: {
  primary: {
    DEFAULT: '#6366f1', // Indigo
    // ... shades
  },
  xp: '#fbbf24', // Amber for XP
  streak: '#f97316', // Orange for streaks
  health: '#22c55e', // Green for health/water
  strength: '#ef4444', // Red for workouts
  goal: '#8b5cf6', // Purple for goals
}
```

---

## Animations & Micro-interactions

- **Checkbox completion:** Satisfying checkmark draw animation
- **XP gain:** Numbers float up and fade
- **Level up:** Confetti explosion + modal
- **Streak increase:** Fire emoji pulses
- **Achievement unlock:** Badge slides in with glow
- **Water logged:** Droplet splash effect
- **Milestone complete:** Celebration animation + progress bar fills
- **Goal complete:** Major celebration with confetti + modal
- **Pull to refresh:** Custom loading animation
- **Page transitions:** Smooth slide transitions

---

## Testing Requirements

**Pest PHP Tests:**
- Feature tests for all controllers (including GoalController, MilestoneController)
- Unit tests for GamificationService
- Unit tests for GoalService
- Unit tests for all models and relationships
- Test XP calculations and level-ups
- Test streak logic (including streak breaks)
- Test achievement unlocking conditions
- Test goal progress calculations
- Test milestone completion flow
- Test goal linking to tasks/routines/habits

**Aim for 90%+ coverage on business logic.**

---

## Implementation Order

1. **Phase 1: Foundation**
   - Clean up starter kit
   - Set up database schema (all migrations)
   - Create all models with relationships
   - Set up gamification service
   - Implement user stats initialization

2. **Phase 2: Goals System**
   - Goal CRUD
   - Milestone CRUD
   - Protocol CRUD
   - Goal progress calculation
   - Goal print view
   - Goal templates

3. **Phase 3: Core Daily Features**
   - Dashboard with goal widget
   - Routine tracking (full CRUD + completion)
   - Habit tracking (full CRUD + logging)
   - Task management (full CRUD + completion)
   - Link tasks/routines/habits to goals

4. **Phase 4: Health Features**
   - Workout logging
   - Water tracking
   - Basic stats/charts

5. **Phase 5: Gamification**
   - XP awarding on all actions (including goals/milestones)
   - Level-up system
   - Achievement checking and unlocking
   - Streak tracking

6. **Phase 6: Polish**
   - Motivation quotes
   - All animations and micro-interactions
   - Theme system (dark/light/system)
   - PWA setup
   - Final UI polish

7. **Phase 7: Testing**
   - Write all Pest tests
   - Fix any bugs found
   - Performance optimization

---

## Deliverables Checklist

- [ ] Clean codebase (no starter kit remnants)
- [ ] All database migrations
- [ ] All models with relationships
- [ ] All controllers with full CRUD
- [ ] All Vue pages and components
- [ ] Goals system fully working with milestones and protocols
- [ ] Goal linking to tasks/routines/habits
- [ ] Goal print view matching original design
- [ ] Gamification system fully working
- [ ] PWA installable on mobile
- [ ] Dark/Light/System theme toggle
- [ ] Responsive mobile-first design
- [ ] All seeders (achievements, quotes, workout types, goal templates)
- [ ] Pest tests with 90%+ coverage on services
- [ ] No console errors or warnings

---

## Final Notes

- Prioritize **mobile UX** — this will primarily be used on phones
- Keep the UI **clean and fast** — no unnecessary complexity
- Make completing actions feel **rewarding** (animations, sounds optional)
- Goals should feel **achievable** — celebrate every milestone
- The user should feel motivated to open the app daily
- Build for **offline-first** where possible
- Code should be clean, well-organized, and follow Laravel/Vue best practices

**Start by exploring the existing codebase, removing unnecessary starter kit files, then proceed through the implementation phases systematically.**

---

## Database Selection

**Primary Database: PostgreSQL (Production) / SQLite (Development)**

```env
# .env.example
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=maxlife
DB_USERNAME=maxlife
DB_PASSWORD=secret

# For local development, SQLite is acceptable:
# DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database.sqlite
```

**Why PostgreSQL:**
- Superior JSON/JSONB support for array fields
- Better date/time functions for streak calculations
- Window functions for analytics and leaderboards
- Partial indexes for performance optimization
- Better concurrent write handling for future scaling

---

## Database Schema Design Rules

Follow these rules strictly when designing and implementing the database schema. These ensure consistency, performance, maintainability, and proper Laravel conventions.

### Rule 1: Naming Conventions

```
TABLES:
- Use snake_case, plural nouns: users, goals, goal_milestones
- Pivot tables: singular alphabetical order with underscore: goal_task, habit_user
- Use descriptive names: routine_completions NOT completions

COLUMNS:
- Use snake_case: created_at, daily_goal_ml, xp_value
- Foreign keys: singular_table_id: user_id, goal_id, milestone_id
- Booleans: is_* or has_*: is_active, is_featured, has_reminder
- Dates: *_at for timestamps, *_date for dates: completed_at, due_date
- Counts/Totals: *_count or total_*: perfect_days_count, total_xp

INDEXES:
- idx_{table}_{columns}: idx_goals_user_id_status
- Unique: uniq_{table}_{columns}: uniq_user_achievements_user_achievement
```

### Rule 2: Primary Keys & Foreign Keys

```php
// ALWAYS use unsigned big integers for IDs
$table->id(); // Auto-incrementing BIGINT

// Foreign keys MUST have explicit constraints
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->foreignId('goal_id')->constrained()->cascadeOnDelete();

// Nullable foreign keys (optional relationships)
$table->foreignId('milestone_id')->nullable()->constrained()->nullOnDelete();
$table->foreignId('category_id')->nullable()->constrained('goal_categories')->nullOnDelete();

// NEVER use string/UUID primary keys unless absolutely necessary (API exposure)
// If needed for external references, add a separate uuid column:
$table->uuid('public_id')->unique();
```

### Rule 3: Timestamps & Soft Deletes

```php
// ALWAYS include timestamps
$table->timestamps(); // created_at, updated_at

// Use soft deletes for user-generated content that might need recovery
$table->softDeletes(); // For: goals, tasks, habits, routines

// DO NOT soft delete for:
// - Log tables (routine_completions, habit_logs, water_logs)
// - Pivot tables
// - System tables (achievements, motivation_quotes)

// Additional timestamp columns when needed:
$table->timestamp('completed_at')->nullable();
$table->timestamp('archived_at')->nullable();
$table->timestamp('last_logged_at')->nullable();
```

### Rule 4: Status & Enum Columns

```php
// Use string enums with defined constants in models
// DO NOT use database-level ENUMs (migration headaches)

$table->string('status')->default('pending');
$table->string('difficulty')->default('medium');
$table->string('priority')->default('medium');

// In the Model, define as constants:
class Goal extends Model
{
    public const STATUS_NOT_STARTED = 'not_started';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_ABANDONED = 'abandoned';

    public const STATUSES = [
        self::STATUS_NOT_STARTED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_PAUSED,
        self::STATUS_ABANDONED,
    ];

    // Add validation in Form Requests
    // 'status' => ['required', 'in:' . implode(',', Goal::STATUSES)]
}
```

### Rule 5: JSON Columns

```php
// Use JSON for flexible array data
$table->json('days_of_week')->nullable(); // [1,2,3,4,5]
$table->json('frequency_days')->nullable(); // [1,3,5] for MWF
$table->json('preferred_categories')->nullable(); // ["fitness", "productivity"]
$table->json('settings')->nullable(); // Flexible settings object

// In Model, cast to array:
protected $casts = [
    'days_of_week' => 'array',
    'frequency_days' => 'array',
    'preferred_categories' => 'array',
    'settings' => 'array',
];

// PostgreSQL: Use jsonb for better indexing (handled automatically by Laravel)
// NEVER store data in JSON that you need to query/filter frequently
// BAD: Storing user_id in a JSON column
// GOOD: Storing flexible configuration or arrays of simple values
```

### Rule 6: Numeric Columns

```php
// XP, coins, counts - use unsigned integers
$table->unsignedInteger('xp_value')->default(10);
$table->unsignedInteger('total_xp')->default(0);
$table->unsignedInteger('coins')->default(0);
$table->unsignedInteger('current_streak')->default(0);
$table->unsignedInteger('sort_order')->default(0);

// Percentages - store as integers (0-100)
$table->unsignedTinyInteger('progress_percentage')->default(0);

// Durations - store in smallest unit (minutes or seconds)
$table->unsignedInteger('duration_minutes')->default(0);
$table->unsignedInteger('reminder_interval_minutes')->default(60);

// Amounts with decimals - use decimal, NOT float
$table->decimal('amount', 10, 2)->default(0);

// Water/measurements - store in base units (ml, grams)
$table->unsignedInteger('amount_ml');
$table->unsignedInteger('daily_goal_ml')->default(2000);
```

### Rule 7: Date & Time Columns

```php
// Full timestamps (date + time + timezone)
$table->timestamp('completed_at')->nullable();
$table->timestamp('logged_at')->useCurrent();
$table->timestamps();

// Date only (no time component)
$table->date('due_date')->nullable();
$table->date('start_date');
$table->date('target_date');
$table->date('logged_date'); // For daily aggregations

// Time only (for reminders, schedules)
$table->time('reminder_time')->nullable();
$table->time('reminder_start_time')->default('08:00');
$table->time('reminder_end_time')->default('22:00');

// In Models, cast appropriately:
protected $casts = [
    'completed_at' => 'datetime',
    'due_date' => 'date',
    'reminder_time' => 'datetime:H:i',
    'start_date' => 'date',
];

// CRITICAL: Store all timestamps in UTC
// Convert to user timezone only in the presentation layer
```

### Rule 8: Indexing Strategy

```php
// ALWAYS index foreign keys (Laravel does this with constrained())
$table->foreignId('user_id')->constrained()->cascadeOnDelete();

// Index columns used in WHERE clauses
$table->index('status');
$table->index('due_date');
$table->index('logged_date');

// Composite indexes for common query patterns
$table->index(['user_id', 'status']); // Active goals for a user
$table->index(['user_id', 'due_date']); // Tasks due for a user
$table->index(['user_id', 'logged_date']); // Daily completions
$table->index(['user_id', 'is_active']); // Active routines/habits

// Unique constraints
$table->unique(['user_id', 'routine_id', 'completed_date']); // One completion per day
$table->unique(['user_id', 'habit_id', 'logged_date']); // One log per habit per day
$table->unique(['user_id', 'achievement_id']); // One unlock per achievement

// Index order matters! Most selective column first
// Good: ['user_id', 'status'] (user_id is more selective)
// Bad: ['status', 'user_id'] (status has few distinct values)
```

### Rule 9: Default Values & Nullability

```php
// RULE: Be explicit about nullability
// If a column CAN be null, mark it ->nullable()
// If a column should NEVER be null, provide a default or make it required

// Required fields - no default, not nullable
$table->string('title');
$table->string('name');

// Optional fields - nullable
$table->text('description')->nullable();
$table->text('notes')->nullable();
$table->foreignId('category_id')->nullable();

// Fields with sensible defaults
$table->string('status')->default('pending');
$table->boolean('is_active')->default(true);
$table->unsignedInteger('sort_order')->default(0);
$table->unsignedInteger('xp_value')->default(10);

// Timestamps that track events - nullable until event occurs
$table->timestamp('completed_at')->nullable();
$table->timestamp('archived_at')->nullable();

// NEVER use empty string as default for nullable fields
// BAD: $table->string('description')->default('');
// GOOD: $table->string('description')->nullable();
```

### Rule 10: Pivot Tables

```php
// Pivot tables for many-to-many relationships
// Name: singular, alphabetical order: goal_task, goal_routine

Schema::create('goal_tasks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
    $table->foreignId('task_id')->constrained()->cascadeOnDelete();
    $table->foreignId('milestone_id')->nullable()->constrained('goal_milestones')->nullOnDelete();
    $table->timestamps();
    
    // Prevent duplicate links
    $table->unique(['goal_id', 'task_id']);
});

// Pivot with additional data
Schema::create('goal_routines', function (Blueprint $table) {
    $table->id();
    $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
    $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
    $table->foreignId('milestone_id')->nullable()->constrained('goal_milestones')->nullOnDelete();
    $table->unsignedTinyInteger('contribution_weight')->default(5); // 1-10 scale
    $table->timestamps();
    
    $table->unique(['goal_id', 'routine_id']);
});

// In Models, define the relationship with pivot data:
public function routines(): BelongsToMany
{
    return $this->belongsToMany(Routine::class, 'goal_routines')
        ->withPivot(['milestone_id', 'contribution_weight'])
        ->withTimestamps();
}
```

### Rule 11: Log/Event Tables

```php
// Log tables record events - optimized for INSERT and time-range queries
// These tables can grow large, design for performance

Schema::create('routine_completions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->timestamp('completed_at')->useCurrent();
    $table->date('completed_date'); // Denormalized for fast daily queries
    $table->timestamps();
    
    // Critical indexes for log tables
    $table->index(['user_id', 'completed_date']); // Daily summary
    $table->index(['routine_id', 'completed_date']); // Routine history
    $table->unique(['routine_id', 'completed_date']); // One per day
});

// DENORMALIZATION IS OK for log tables
// Store completed_date separately even though it's derivable from completed_at
// This avoids DATE() function calls in queries which can't use indexes
```

### Rule 12: Settings & Configuration Tables

```php
// One-to-one settings tables for complex per-user configuration
Schema::create('user_water_settings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
    $table->unsignedInteger('daily_goal_ml')->default(2000);
    $table->unsignedInteger('glass_size_ml')->default(250);
    $table->boolean('reminder_enabled')->default(true);
    $table->unsignedInteger('reminder_interval_minutes')->default(60);
    $table->time('reminder_start_time')->default('08:00');
    $table->time('reminder_end_time')->default('22:00');
    $table->timestamps();
});

// Create settings record when user is created (Observer or Event)
// User::created(fn($user) => $user->waterSettings()->create());
```

### Rule 13: System/Seed Data Tables

```php
// Tables with system-defined data that users don't modify
// These are seeded once and rarely change

Schema::create('achievements', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique(); // For code references
    $table->text('description');
    $table->string('icon');
    $table->unsignedInteger('xp_reward')->default(0);
    $table->unsignedInteger('coins_reward')->default(0);
    $table->string('requirement_type'); // tasks_completed, streak_days, etc.
    $table->unsignedInteger('requirement_value'); // 10, 30, etc.
    $table->boolean('is_secret')->default(false); // Hidden until unlocked
    $table->unsignedInteger('sort_order')->default(0);
    $table->timestamps();
});

// Reference by slug in code, not ID:
Achievement::where('slug', 'first-blood')->first();
// This survives re-seeding with different IDs
```

### Rule 14: Query Performance Patterns

```php
// When designing schema, consider these common query patterns:

// 1. DASHBOARD QUERIES - Must be fast
// "Get today's routines for user with completion status"
// Required indexes: ['user_id', 'is_active'], ['routine_id', 'completed_date']

// 2. STREAK CALCULATION
// "Count consecutive days with all dailies completed"
// Store current_streak on user_stats, update on each completion
// Don't calculate from logs every time

// 3. PROGRESS AGGREGATIONS
// "Goal progress based on linked task completions"
// Consider storing progress_percentage on goals, update via observer
// Trade-off: Slight denormalization vs. complex real-time calculation

// 4. LEADERBOARDS (future feature)
// "Top 10 users by XP this week"
// Use PostgreSQL window functions
// Consider materialized views for complex aggregations

// 5. HISTORY VIEWS
// "Show habit completion calendar for past 3 months"
// Ensure proper indexing on (habit_id, logged_date)
// Paginate or limit date ranges
```

### Rule 15: Migration Best Practices

```php
// Migration file naming: YYYY_MM_DD_HHMMSS_description.php
// 2025_01_20_000001_create_goals_table.php
// 2025_01_20_000002_create_goal_milestones_table.php

// Order migrations by dependency:
// 1. Independent tables (users, achievements, motivation_quotes)
// 2. Tables depending on users (goals, routines, habits, tasks)
// 3. Child tables (goal_milestones, routine_completions)
// 4. Pivot tables (goal_tasks, user_achievements)
// 5. Settings tables (user_stats, user_water_settings)

// ALWAYS include down() method that properly reverses up()
public function down(): void
{
    Schema::dropIfExists('goal_milestones');
}

// For column modifications, create new migration, don't edit existing:
// 2025_01_25_000001_add_archived_at_to_goals_table.php

// Use database transactions for complex migrations:
public function up(): void
{
    DB::transaction(function () {
        // Multiple related changes
    });
}
```

### Rule 16: Model Relationships Summary

```php
// Define ALL relationships explicitly in models
// Use proper return types

class User extends Model
{
    // One-to-One
    public function stats(): HasOne
    {
        return $this->hasOne(UserStats::class);
    }
    
    public function waterSettings(): HasOne
    {
        return $this->hasOne(UserWaterSettings::class);
    }
    
    // One-to-Many
    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }
    
    // Many-to-Many
    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->withPivot('unlocked_at')
            ->withTimestamps();
    }
    
    // Has-Many-Through (goals through milestones)
    public function milestones(): HasManyThrough
    {
        return $this->hasManyThrough(GoalMilestone::class, Goal::class);
    }
}

class Goal extends Model
{
    // Belongs-To
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // Has-Many with ordering
    public function milestones(): HasMany
    {
        return $this->hasMany(GoalMilestone::class)->orderBy('sort_order');
    }
    
    public function protocols(): HasMany
    {
        return $this->hasMany(GoalProtocol::class)->orderBy('sort_order');
    }
    
    // Many-to-Many with pivot data
    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'goal_tasks')
            ->withPivot('milestone_id')
            ->withTimestamps();
    }
}
```

### Rule 17: Data Integrity Constraints

```php
// Use database-level constraints, don't rely solely on Laravel validation

// Foreign key constraints (already covered)
$table->foreignId('user_id')->constrained()->cascadeOnDelete();

// Check constraints (PostgreSQL)
// For MySQL, these are parsed but not enforced - use app validation
DB::statement('ALTER TABLE goals ADD CONSTRAINT check_progress CHECK (progress_percentage >= 0 AND progress_percentage <= 100)');

// Unique constraints for business rules
$table->unique(['user_id', 'slug']); // Unique slugs per user
$table->unique(['user_id', 'routine_id', 'completed_date']); // One completion per day

// NOT NULL is a constraint - use it appropriately
// If your app NEVER allows null, make the column NOT NULL
```

### Rule 18: Performance Checklist

Before finalizing schema, verify:

```
[ ] Every foreign key has an index (constrained() does this)
[ ] Columns in WHERE clauses are indexed
[ ] Composite indexes match query patterns (correct column order)
[ ] Log tables have date-based indexes for range queries
[ ] No missing indexes on columns used in ORDER BY
[ ] JSON columns are not used for frequently filtered data
[ ] Denormalized fields exist where real-time calculation is expensive
[ ] Large text fields are nullable (not empty string default)
[ ] Timestamps use appropriate precision (timestamp vs date vs time)
[ ] Settings tables use user_id as unique (not just foreign key)
```

---

## Complete Migration Order

Execute migrations in this order to respect dependencies:

```
1. create_users_table (Laravel default)
2. create_achievements_table
3. create_motivation_quotes_table
4. create_workout_types_table
5. create_goal_categories_table
6. create_task_categories_table
7. create_goals_table
8. create_goal_milestones_table
9. create_goal_protocols_table
10. create_routines_table
11. create_habits_table
12. create_tasks_table
13. create_workouts_table
14. create_water_logs_table
15. create_routine_completions_table
16. create_habit_logs_table
17. create_goal_tasks_table (pivot)
18. create_goal_routines_table (pivot)
19. create_goal_habits_table (pivot)
20. create_user_stats_table
21. create_user_achievements_table (pivot)
22. create_user_water_settings_table
23. create_user_motivation_settings_table
24. create_user_favorite_quotes_table (pivot)
```