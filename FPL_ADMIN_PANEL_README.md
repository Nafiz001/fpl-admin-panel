# FPL Admin Panel

A comprehensive Fantasy Premier League (FPL) administration panel built with Laravel that provides FPL functionality with database operation tracking and SQL query visualization.

## Features

### FPL Functionality
- **Dashboard**: Overview of teams, players, gameweeks, and top performers
- **Players**: Browse, filter, and search all FPL players with detailed statistics
- **Teams**: View all Premier League teams with player statistics
- **My Team**: Build and manage your FPL team with formation selection
- **Fixtures**: View upcoming Premier League matches
- **Results**: Browse completed match results with statistics
- **Points**: Leaderboard of top-performing players

### Database Administration
- **SQL Console**: Execute custom SQL queries with syntax highlighting
- **Query History**: Track all executed SQL queries with timestamps
- **Data Seeding**: Populate database with sample FPL data
- **Real-time Query Logging**: See exactly what SQL queries are executed for each FPL operation

## Technology Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Bootstrap 5, jQuery
- **Database**: MySQL
- **Icons**: Font Awesome
- **Styling**: Custom FPL-themed CSS

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd fpl-admin-panel
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   Update your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fpl
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Access the application**
   Open your browser and go to `http://localhost:8000`

## Database Schema

The application uses the same database schema as the main Fantasy Premier League project:

### Core Tables
- `teams` - Premier League teams
- `players` - FPL players
- `gameweeks` - FPL gameweeks
- `player_stats` - Player statistics by gameweek
- `user_teams` - User's FPL team selections

### Additional Tables
- `sql_histories` - Tracks all executed SQL queries
- `fixtures` - Upcoming matches
- `matches` - Completed matches

## Usage

### FPL Features

1. **Dashboard**: Get an overview of your FPL data with key statistics and top performers
2. **Players**: Filter players by position, team, price range, and sort by various metrics
3. **My Team**: Build your FPL team by selecting players within budget constraints
4. **Teams**: Browse all Premier League teams and their player statistics
5. **Fixtures & Results**: Stay updated with upcoming and completed matches

### Database Administration

1. **SQL Console**: Execute custom queries and view results in a formatted table
2. **Query History**: Review all previously executed queries with execution details
3. **Data Seeding**: Populate the database with sample data using the "Seed Database" button

### Query Tracking

Every FPL operation logs its SQL queries, allowing you to:
- Learn how different features translate to database operations
- Debug performance issues
- Understand the data model better
- Track database usage patterns

## Database Seeding

The application includes a comprehensive seeding system that populates the database with:
- 20 Premier League teams with realistic statistics
- 25+ players from major teams
- 38 gameweeks with proper scheduling
- Player statistics for the current gameweek
- Sample formations and team configurations

Use the "Seed Database" button on the dashboard to populate the database with sample data.

## FPL Integration

This admin panel is designed to work with the main Fantasy Premier League project by:
- Using the same database schema
- Supporting the same data models
- Providing administrative tools for data management
- Offering query-level insights into FPL operations

## Key Features

### Real-time Query Logging
- Every database operation is logged and displayed
- SQL queries are formatted for readability
- Query execution times and result counts are tracked
- Historical query data is preserved

### Responsive Design
- Mobile-friendly interface
- Bootstrap-based layout
- FPL-themed styling with official colors
- Intuitive navigation between features

### Team Management
- Support for all FPL formations (3-4-3, 3-5-2, 4-3-3, etc.)
- Budget management (£100m limit)
- Captain and vice-captain selection
- Bench management

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support or questions, please open an issue in the GitHub repository.
