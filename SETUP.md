# Yearly Planning & Achievement Tracking System - Setup Guide

## Overview
This is a complete Yii2 Advanced application for user yearly planning and achievement tracking with beautiful UI, charts, and comprehensive features.

## Features Implemented

### ✅ Core Features
1. **User Authentication & Profiles**
   - Secure login/registration
   - User roles (Admin, User)
   - User profiles with first name, last name, and bio

2. **Planning Module**
   - Create yearly plans with title, description, start/end dates
   - Priority levels (High, Medium, Low)
   - Categories (Work, Personal, Fitness, Education, Health, Finance, Travel, Other)
   - Status tracking (Not Started, In Progress, Completed, Cancelled)

3. **Task Management**
   - Break down plans into tasks
   - Task status (Not Started, In Progress, Completed)
   - Progress tracking (percentage)
   - Due dates

4. **Dashboard & Visualization**
   - Beautiful dashboard with statistics cards
   - ChartJS integration for data visualization
   - Progress bars and completion tracking
   - Plans by category charts
   - Recent plans and tasks display

5. **Admin Panel**
   - Admin dashboard with system-wide statistics
   - User management
   - Plans overview
   - Charts and analytics

### ✅ UI/UX
- Modern Bootstrap 5 design
- Beautiful gradient backgrounds
- Responsive card layouts
- Mobile-friendly interface
- Clean navigation menus

## Database Setup

1. **Run Migrations**
   ```bash
   php yii migrate
   ```
   
   This will create the following tables:
   - `user_profile` - Extended user information
   - `plan` - Yearly plans
   - `task` - Tasks for plans
   - `achievement` - Achievement tracking
   - Adds `role` column to `user` table

2. **Create Admin User** (via database or Gii)
   - Set a user's `role` field to `'admin'` in the database
   - Or use the application's signup feature and update via database

## Application Structure

### Frontend (User-facing)
- **Dashboard**: `/site/index` - Main dashboard with statistics and charts
- **Plans**: `/plan/*` - CRUD operations for plans
- **Tasks**: `/task/*` - CRUD operations for tasks
- **Profile**: `/user/profile` - User profile management

### Backend (Admin)
- **Admin Dashboard**: `/admin/index` - System statistics
- **Users**: `/admin/users` - User management
- **Plans**: `/admin/plans` - All plans overview

## Models Created

- `common/models/Plan` - Plans model
- `common/models/Task` - Tasks model
- `common/models/UserProfile` - User profiles
- `common/models/Achievement` - Achievements
- `common/models/PlanSearch` - Plan search model

## Controllers Created

### Frontend
- `frontend/controllers/PlanController` - Plan CRUD
- `frontend/controllers/TaskController` - Task CRUD
- `frontend/controllers/UserController` - Profile management

### Backend
- `backend/controllers/AdminController` - Admin panel

## Key Features

1. **Progress Calculation**: Plan progress is automatically calculated based on task progress
2. **Access Control**: Users can only view/edit their own plans and tasks
3. **Role-based Access**: Admin users have access to admin panel
4. **Beautiful UI**: Modern design with gradients, cards, and charts
5. **Responsive**: Works on desktop, tablet, and mobile devices

## Usage

1. **User Registration/Login**: Use the standard Yii2 signup/login
2. **Create Plans**: Navigate to "My Plans" → "Create New Plan"
3. **Add Tasks**: View a plan → "Add Task" or "View Tasks"
4. **Track Progress**: Update task progress, plan progress auto-calculates
5. **View Dashboard**: See statistics and charts on the dashboard

## Notes

- Flash messages are used for notifications (built-in Yii2 feature)
- ChartJS is loaded via CDN in views that need it
- Email notifications can be extended using Yii2's mailer component
- All forms use Bootstrap 5 styling
- HTML5 date inputs are used for date fields

## Extending

To add email notifications:
1. Configure mailer in `common/config/main-local.php`
2. Create notification service in `common/services/`
3. Add cron jobs or queue system for scheduled reminders

To add more charts:
1. ChartJS is already included via CDN
2. Add canvas elements in views
3. Use ChartJS API to create charts

## Troubleshooting

- **Migration errors**: Make sure database connection is configured in `common/config/main-local.php`
- **Permission errors**: Ensure proper file permissions on `runtime/` and `web/assets/`
- **CSS/JS not loading**: Run `php yii asset/clear-all` and clear browser cache

