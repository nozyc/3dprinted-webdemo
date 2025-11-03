# 3D Printed - Educational Demo

> **⚠️ IMPORTANT: This is an educational demo project created for learning purposes only.**

A simple PHP-based website about 3D printing technology, demonstrating basic web development concepts including template parsing, routing, and content management.

## 📋 Project Overview

This project is a demonstration website for a 3D printing information hub. It showcases a basic MVC-like architecture using PHP without any frameworks, implementing custom template parsing and routing mechanisms.

## 🎯 Educational Purpose

This project was developed as an **educational demonstration** to illustrate:
- Basic PHP programming concepts
- Template-based rendering system
- Simple routing mechanism
- File-based content management
- Object-oriented PHP design patterns

**This project is NOT intended for production use.**

## 🏗️ Project Structure

```
task-3dprinted/
├── contents/          # Page content files
│   ├── 404.php
│   ├── about.php
│   ├── articles.php
│   ├── contact.php
│   └── home.php
├── src/              # Core PHP classes
│   ├── DataBase.php
│   ├── DataTemplate.php
│   ├── File.php
│   ├── index.php
│   ├── ParseTemplate.php
│   ├── Response.php
│   ├── Site.php
│   └── ToArrayInterface.php
├── style/            # CSS stylesheets
│   └── main.css
└── templates/        # HTML templates
    ├── 404.html
    ├── about.html
    ├── articles.html
    ├── contact.html
    ├── home.html
    └── main.html
```

## 🔧 Core Components

### Template System
- **ParseTemplate.php**: Handles template parsing and variable substitution
- **DataTemplate.php**: Manages template data and content
- **main.html**: Main layout template with navigation and footer

### Routing
- **index.php**: Entry point with basic GET parameter routing (`?site=pagename`)
- Routes to different content files based on the `site` parameter

### Content Management
- Individual PHP files in `contents/` directory for each page
- Pages include: Home, Articles, Contact, About Us, and 404 error page

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- Web server (Apache, Nginx, or PHP built-in server)

### Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd task-3dprinted
```

2. Start a local PHP development server:
```bash
cd src
php -S localhost:8000
```

3. Open your browser and navigate to:
```
http://localhost:8000
```

## 📱 Navigation

The website includes the following pages:
- **Home** (`/` or `?site=home`) - Welcome page with introduction to 3D printing
- **Articles** (`?site=articles`) - Articles about 3D printing
- **Contact** (`?site=contact`) - Contact information
- **About Us** (`?site=about`) - About the project

## 🎨 Styling

The project uses custom CSS with:
- Dark theme (background: #19191c)
- Responsive layout
- Sticky header navigation
- Fixed footer
- Modern, clean design

## ⚠️ Limitations

As this is an educational demo:
- No database integration (despite DataBase.php file)
- No form handling or user input validation
- No security measures for production environments
- Basic error handling
- No authentication or authorization system

## 📚 Learning Objectives

This project demonstrates:
1. **Template Pattern**: Separating HTML structure from data
2. **MVC Concepts**: Basic separation of concerns
3. **Routing**: Simple query-parameter based navigation
4. **PHP OOP**: Classes, interfaces, and object-oriented design
5. **File Organization**: Structured project layout

## 🤝 Contributing

As this is an educational demo, contributions are welcome for:
- Documentation improvements
- Code comments and explanations
- Additional educational features
- Bug fixes

## 📄 License

MIT License

Copyright (c) 2025

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.