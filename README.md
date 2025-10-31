# Dolphiq Frontend Assessment

Welcome to the Dolphiq Frontend Assessment! This project is designed to evaluate frontend development skills using the TALL stack (Tailwind CSS, Alpine.js, Laravel, Livewire) within a modern Laravel application.

## Table of Contents

- [About This Assessment](#about-this-assessment)
- [Technology Stack](#technology-stack)
- [Prerequisites](#prerequisites)
- [Installing DDEV](#installing-ddev)
  - [macOS](#macos)
  - [Linux](#linux)
  - [Windows (WSL2)](#windows-wsl2)
- [Project Setup](#project-setup)
- [Running the Application](#running-the-application)
- [Common Commands](#common-commands)
- [Testing](#testing)
- [Code Style](#code-style)
- [Troubleshooting](#troubleshooting)
- [Additional Resources](#additional-resources)

## About This Assessment

This is a frontend development assessment project built on Laravel 12 using the TALL stack. The project is configured to run using DDEV, a Docker-based local development environment that provides a consistent development experience across different operating systems.

## Technology Stack

This project uses the following technologies:

### Core Framework
- **[Laravel 12](https://laravel.com/docs/12.x)** - The PHP framework for web artisans
- **PHP 8.3** - Modern PHP version with performance improvements

### TALL Stack Components

#### Tailwind CSS
- **[Tailwind CSS v4](https://tailwindcss.com/docs)** - Utility-first CSS framework
- **[@tailwindcss/typography](https://tailwindcss.com/docs/typography-plugin)** - Beautiful typographic defaults

#### Alpine.js
- **[Alpine.js v3](https://alpinejs.dev/)** - Lightweight JavaScript framework
- **[@alpinejs/focus](https://alpinejs.dev/plugins/focus)** - Focus management utilities

#### Laravel & Livewire
- **[Livewire v3](https://livewire.laravel.com/docs)** - Full-stack framework for Laravel
- **[Livewire Volt v1](https://livewire.laravel.com/docs/volt)** - Single-file components for Livewire
- **[Flux UI v2 (Free)](https://fluxui.dev/)** - Beautiful UI components for Livewire

### Authentication & Testing
- **[Laravel Fortify](https://laravel.com/docs/12.x/fortify)** - Headless authentication backend
- **[Pest v4](https://pestphp.com/)** - Elegant PHP testing framework

### Development Tools
- **[DDEV](https://ddev.com/)** - Docker-based local development environment
- **[Vite](https://vite.dev/)** - Next generation frontend tooling
- **[Laravel Pint](https://laravel.com/docs/12.x/pint)** - Code style fixer
- **MariaDB 10.11** - Database server

## Prerequisites

Before you begin, ensure you have the following installed:

1. **Docker Desktop** (required for DDEV)
   - macOS: [Download Docker Desktop for Mac](https://www.docker.com/products/docker-desktop)
   - Windows: [Download Docker Desktop for Windows](https://www.docker.com/products/docker-desktop)
   - Linux: [Install Docker Engine](https://docs.docker.com/engine/install/)

2. **Git** - For cloning the repository
   - macOS: Pre-installed or via Xcode Command Line Tools
   - Windows: [Git for Windows](https://git-scm.com/download/win)
   - Linux: `sudo apt-get install git` (Debian/Ubuntu) or `sudo yum install git` (RHEL/CentOS)

## Installing DDEV

DDEV is a Docker-based local development environment that makes it easy to run web applications locally. Follow the instructions below for your operating system.

### macOS

#### Option 1: Using Homebrew (Recommended)

```bash
# Install Homebrew if not already installed
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install DDEV
brew install ddev/ddev/ddev

# Verify installation
ddev version
```

#### Option 2: Using the Installation Script

```bash
# Download and run the installation script
curl -fsSL https://ddev.com/install.sh | bash

# Verify installation
ddev version
```

### Linux

#### Ubuntu/Debian

```bash
# Install required dependencies
sudo apt-get update
sudo apt-get install -y curl

# Download and run the installation script
curl -fsSL https://ddev.com/install.sh | bash

# Add your user to the docker group (to run Docker without sudo)
sudo usermod -aG docker $USER

# Log out and back in for group changes to take effect
# Then verify installation
ddev version
```

#### Fedora/RHEL/CentOS

```bash
# Install required dependencies
sudo dnf install -y curl

# Download and run the installation script
curl -fsSL https://ddev.com/install.sh | bash

# Add your user to the docker group
sudo usermod -aG docker $USER

# Log out and back in for group changes to take effect
# Then verify installation
ddev version
```

### Windows (WSL2)

For the best experience on Windows, we recommend using WSL2 (Windows Subsystem for Linux).

#### Step 1: Install WSL2

1. Open PowerShell as Administrator and run:
   ```powershell
   wsl --install
   ```

2. Restart your computer when prompted

3. After restart, set up your Ubuntu username and password

#### Step 2: Install Docker Desktop

1. Download and install [Docker Desktop for Windows](https://www.docker.com/products/docker-desktop)
2. Open Docker Desktop
3. Go to Settings → General → Enable "Use the WSL 2 based engine"
4. Go to Settings → Resources → WSL Integration
5. Enable integration with your Ubuntu distribution

#### Step 3: Install DDEV in WSL2

Open your WSL2 terminal (Ubuntu) and run:

```bash
# Update package lists
sudo apt-get update

# Install required dependencies
sudo apt-get install -y curl

# Download and run the installation script
curl -fsSL https://ddev.com/install.sh | bash

# Verify installation
ddev version
```

#### Step 4: Configure Docker

```bash
# Add your user to the docker group
sudo usermod -aG docker $USER

# Restart WSL2 for changes to take effect
exit
# Then reopen your WSL2 terminal
```

### Verify DDEV Installation

After installing DDEV, verify it's working correctly:

```bash
# Check DDEV version
ddev version

# Check Docker is running
docker ps

# Test DDEV
ddev poweroff
```

## Project Setup

Once DDEV is installed, follow these steps to set up the project:

### 1. Clone the Repository

```bash
# Clone the project (replace with your repository URL if different)
git clone <repository-url> dolphiq-frontend-assessment
cd dolphiq-frontend-assessment
```

### 2. Start DDEV

```bash
# Start the DDEV environment
ddev start
```

This command will:
- Create and start Docker containers for the web server, database, and other services
- Set up the project at `https://dolphiq-frontend-assessment.ddev.site`

### 3. Install Dependencies

```bash
# Install PHP dependencies
ddev composer install

# Install Node.js dependencies
ddev npm install
```

### 4. Environment Setup

```bash
# Copy the example environment file
ddev exec cp .env.example .env

# Generate application key
ddev artisan key:generate
```

### 5. Database Setup

```bash
# Run database migrations
ddev artisan migrate

# (Optional) Seed the database with sample data
ddev artisan db:seed
```

### 6. Build Frontend Assets

```bash
# Build frontend assets for production
ddev npm run build
```

### 7. Access the Application

Open your browser and visit:
- **HTTPS**: https://dolphiq-frontend-assessment.ddev.site
- **HTTP**: http://dolphiq-frontend-assessment.ddev.site

## Running the Application

### Development Mode

For active development with hot module replacement (HMR):

```bash
# Start Vite dev server with hot reload
ddev npm run dev
```

This will start the Vite development server at `https://dolphiq-frontend-assessment.ddev.site:5173` and enable hot module replacement for instant feedback on your changes.

### All Development Services

To run all development services simultaneously (Laravel server, queue worker, logs, and Vite):

```bash
# Inside the container
ddev ssh
composer run dev

# Or directly
ddev composer run dev
```

This command runs:
- Laravel development server
- Queue worker
- Laravel Pail (log viewer)
- Vite dev server with HMR

### Production Build

```bash
# Build optimized assets for production
ddev npm run build
```

## Common Commands

### DDEV Commands

```bash
# Start the project
ddev start

# Stop the project
ddev stop

# Restart the project
ddev restart

# SSH into the web container
ddev ssh

# Run Artisan commands
ddev artisan <command>

# Run Composer commands
ddev composer <command>

# Run NPM commands
ddev npm <command>

# View logs
ddev logs

# Access MySQL/MariaDB
ddev mysql

# Import database
ddev import-db --file=database.sql.gz

# Export database
ddev export-db --file=database.sql.gz

# Get project info
ddev describe

# Stop all DDEV projects
ddev poweroff
```

### Laravel Artisan Commands

```bash
# List all available routes
ddev artisan route:list

# Create a new Livewire component
ddev artisan make:livewire ComponentName

# Create a new Volt component
ddev artisan make:volt component-name

# Clear application cache
ddev artisan cache:clear
ddev artisan config:clear
ddev artisan view:clear

# Run database migrations
ddev artisan migrate

# Rollback last migration
ddev artisan migrate:rollback

# Generate IDE helper files (if installed)
ddev artisan ide-helper:generate
```

### NPM Commands

```bash
# Install dependencies
ddev npm install

# Run development server
ddev npm run dev

# Build for production
ddev npm run build

# Update dependencies
ddev npm update
```

## Testing

This project uses Pest for testing. Tests are located in the `tests/` directory.

### Running Tests

```bash
# Run all tests
ddev artisan test

# Run specific test file
ddev artisan test tests/Feature/ExampleTest.php

# Run tests with coverage
ddev artisan test --coverage

# Run tests matching a filter
ddev artisan test --filter=testName

# Run tests in parallel
ddev artisan test --parallel
```

### Test Structure

- **Unit Tests**: `tests/Unit/` - Test individual classes and methods
- **Feature Tests**: `tests/Feature/` - Test complete features and user flows
- **Browser Tests**: `tests/Browser/` - End-to-end browser testing with Pest v4

### Writing Tests

Example Pest test:

```php
<?php

use App\Models\User;

test('user can view dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Dashboard');
});
```

## Code Style

This project uses Laravel Pint for code style enforcement.

### Running Pint

```bash
# Fix code style issues in modified files
ddev exec vendor/bin/pint --dirty

# Fix code style issues in all files
ddev exec vendor/bin/pint

# Check code style without fixing
ddev exec vendor/bin/pint --test
```

Pint automatically formats your code according to Laravel's coding standards. Always run Pint before committing your changes.

## Troubleshooting

### DDEV won't start

```bash
# Stop all DDEV projects
ddev poweroff

# Restart Docker Desktop
# Then try starting again
ddev start
```

### Port conflicts

If you get port conflict errors, check what's using the ports:

```bash
# macOS/Linux
sudo lsof -i :80
sudo lsof -i :443

# Stop other services or change DDEV ports
ddev config --router-http-port=8080 --router-https-port=8443
```

### Database connection issues

```bash
# Restart the database container
ddev restart

# Check database status
ddev describe
```

### Frontend assets not updating

```bash
# Stop Vite dev server (Ctrl+C if running)
# Clear Vite cache
ddev ssh
rm -rf node_modules/.vite
exit

# Rebuild assets
ddev npm run build

# Or restart dev server
ddev npm run dev
```

### Permission issues (Linux)

```bash
# Fix file permissions
ddev exec chmod -R 755 storage bootstrap/cache
ddev exec chmod -R 775 storage bootstrap/cache

# Or use DDEV's built-in fix
ddev exec "chmod -R ug+rw storage bootstrap/cache"
```

### Clear all caches

```bash
# Clear Laravel caches
ddev artisan config:clear
ddev artisan cache:clear
ddev artisan view:clear
ddev artisan route:clear

# Clear Composer cache
ddev composer clear-cache

# Clear NPM cache
ddev npm cache clean --force
```

### "Class not found" errors

```bash
# Regenerate Composer autoload files
ddev composer dump-autoload
```

### Vite manifest errors

If you see "Unable to locate file in Vite manifest":

```bash
# Build assets
ddev npm run build

# Or run dev server
ddev npm run dev
```

## Additional Resources

### Documentation

- **Laravel 12**: https://laravel.com/docs/12.x
- **Livewire 3**: https://livewire.laravel.com/docs
- **Livewire Volt**: https://livewire.laravel.com/docs/volt
- **Flux UI**: https://fluxui.dev/
- **Tailwind CSS v4**: https://tailwindcss.com/docs
- **Alpine.js**: https://alpinejs.dev/
- **Pest**: https://pestphp.com/
- **DDEV**: https://ddev.readthedocs.io/

### Learning Resources

- **Laravel Bootcamp**: https://bootcamp.laravel.com/
- **Laracasts**: https://laracasts.com/ (Video tutorials)
- **Livewire Screencasts**: https://livewire.laravel.com/screencasts

### Community

- **Laravel Discord**: https://discord.gg/laravel
- **Laracasts Forum**: https://laracasts.com/discuss
- **GitHub Discussions**: https://github.com/laravel/framework/discussions

### Getting Help

If you encounter issues:

1. Check the [Troubleshooting](#troubleshooting) section above
2. Review DDEV documentation: https://ddev.readthedocs.io/
3. Check Laravel documentation: https://laravel.com/docs
4. Ask your team lead or mentor

## Project Structure

```
dolphiq-frontend-assessment/
├── app/                    # Application code
│   ├── Http/              # Controllers, middleware
│   ├── Models/            # Eloquent models
│   └── Livewire/          # Livewire components (if not using Volt)
├── bootstrap/             # Framework bootstrap
├── config/                # Configuration files
├── database/              # Migrations, seeders, factories
├── public/                # Public assets (entry point)
├── resources/             # Views, CSS, JS
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript
│   └── views/            # Blade templates
│       ├── components/   # Blade components
│       ├── flux/         # Flux UI customizations
│       └── livewire/     # Volt components (if using functional API)
├── routes/                # Route definitions
├── storage/               # Logs, cache, uploads
├── tests/                 # Automated tests
│   ├── Feature/          # Feature tests
│   ├── Unit/             # Unit tests
│   └── Browser/          # Browser tests (Pest v4)
└── vendor/                # Composer dependencies

```

## Assessment Guidelines

When working on this assessment:

1. **Follow TALL Stack Conventions**: Use Tailwind for styling, Alpine for JavaScript interactions, Laravel for backend, and Livewire/Volt for reactive components
2. **Write Tests**: Every feature should have corresponding tests
3. **Code Style**: Run `ddev exec vendor/bin/pint --dirty` before committing
4. **Use Flux UI**: Leverage Flux UI components when available instead of building from scratch
5. **Responsive Design**: Ensure your work is mobile-friendly
6. **Accessibility**: Follow web accessibility best practices
7. **Git Commits**: Make clear, descriptive commit messages

Good luck with your assessment!
