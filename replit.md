# Saham Holding Company Website

## Overview

This is a Laravel-based corporate website for Saham Holding Company (شركة سهم القابضة التجارية), a Saudi investment company with a capital of 200 million SAR and market value of 2 billion SAR. The website showcases the company's multiple business sectors including contracting, supply, trade, real estate, technical services, and project management. The site also features information about their subsidiary company "Shahm National Financial Solutions" (شهم الوطنية للحلول المالية), which provides digital financial services and wallet solutions.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture
- **Technology Stack**: Laravel with Blade templating engine for server-side rendering
- **Styling Framework**: TailwindCSS with custom CSS variables and themes
- **Typography**: Arabic-first design using Tajawal Google Font for optimal Arabic text rendering
- **Layout Direction**: Right-to-left (RTL) layout to support Arabic content
- **Responsive Design**: Mobile-first approach with custom mobile menu functionality
- **Interactive Elements**: Vanilla JavaScript for mobile navigation and smooth scrolling

### Backend Architecture
- **Framework**: Laravel (PHP framework)
- **Architecture Pattern**: MVC (Model-View-Controller) pattern
- **Templating**: Blade templating engine for dynamic content rendering
- **Localization**: Built-in Laravel localization support for Arabic content

### Styling and Design System
- **Color Palette**: Custom brand colors including gold (#EFBA4A), amber (#E2A727), and orange (#ff891c) variants
- **Design Tokens**: CSS custom properties for consistent theming
- **Component Structure**: Modular CSS with utility-first approach using TailwindCSS
- **Background System**: Fixed gradient backgrounds with layered visual effects

### User Interface Components
- **Navigation**: Responsive navigation with mobile hamburger menu
- **Typography**: Arabic-optimized font stack with multiple weights (300-900)
- **Icons**: Font Awesome 6.4.0 for consistent iconography
- **Accessibility**: ARIA attributes for screen reader support

## External Dependencies

### Frontend Libraries
- **TailwindCSS**: Utility-first CSS framework loaded via CDN (browser version)
- **Google Fonts**: Tajawal font family for Arabic typography
- **Font Awesome**: Icon library (v6.4.0) via CDN

### Development Dependencies
- **Laravel Framework**: PHP web application framework
- **Blade Templating**: Laravel's templating engine for dynamic content

### Browser APIs
- **CSS Custom Properties**: For dynamic theming and color management
- **DOM API**: For interactive JavaScript functionality
- **Intersection Observer**: Potential use for scroll-based animations

### Asset Management
- **Static Assets**: CSS and JavaScript files served from public directory
- **CDN Resources**: External fonts and icons loaded from CDN for performance