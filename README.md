<h1 align="center">My Laravel Blog & Portfolio</h1>
Welcome to the My Laravel Blog & Portfolio project! 
This is a versatile web application built with Laravel 10.0, designed to serve as both a blogging platform and a portfolio management tool.

![Bootstrap](https://img.shields.io/badge/bootstrap-%238511FA.svg?style=for-the-badge&logo=bootstrap&logoColor=white) ![SASS](https://img.shields.io/badge/SASS-hotpink.svg?style=for-the-badge&logo=SASS&logoColor=white) ![Vite](https://img.shields.io/badge/vite-%23646CFF.svg?style=for-the-badge&logo=vite&logoColor=white) ![Laravel](https://img.shields.io/badge/laravel-%23FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white)


## Table of Contents

- [Installation](#installation)
- [Usage](#usage)
- [Features](#features)
  - [Blog](#blog)
  - [Portfolio](#portfolio)
  - [Admin Panel](#admin-panel)
- [Contributing](#contributing)
- [License](#license)

## Installation

To get this project up and running on your local machine, follow these steps:

1. Clone the repository:

    ```bash
    git clone https://github.com/your_username/your_repository.git
    cd your_repository
    ```

2. Install PHP dependencies:

    ```bash
    composer install
    ```

3. Copy the example environment file and generate an application key:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. Set up the database configuration in the `.env` file:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database_name
    DB_USERNAME=your_database_user
    DB_PASSWORD=your_database_password
    ```

5. Run database migrations and seeders:

    ```bash
    php artisan migrate --seed
    ```

6. Start the development server:

    ```bash
    php artisan serve
    ```

Visit `http://127.0.0.1:8000` in your browser to see the application in action.

## Usage

This application combines blog and portfolio management functionalities:

### Blog

- **Create and Manage Posts:** Use a rich text editor to create and publish blog posts. Manage posts by editing or deleting them.
- **View Blog Posts:** Navigate to the main blog page to view a list of all published posts. Click on individual posts to view detailed content.

### Portfolio

- **Add and Manage Projects:** Showcase your projects in the portfolio section. Each project can have descriptions, images, and other details.
- **Testimonials:** Display client testimonials to build credibility and trust.

### Admin Panel

- **Dashboard:** Access an admin dashboard to manage both blog and portfolio sections efficiently.
- **CRUD Operations:** Perform CRUD (Create, Read, Update, Delete) operations on blog posts and portfolio projects.
- **User Management:** Manage user roles and permissions.

## Features

- **User Authentication:** Secure login and registration functionality.
- **Responsive Design:** Optimized for various devices.
- **Image Upload:** Upload images for blog posts and portfolio projects.
- **SEO-Friendly URLs:** URLs are designed to be search engine friendly.

## Contributing

We welcome contributions to this project! If you’d like to contribute, please follow these steps:

1. Fork the repository.
2. Create a new branch for your feature (`git checkout -b feature/AmazingFeature`).
3. Make your changes and commit them (`git commit -m 'Add some AmazingFeature'`).
4. Push to your fork (`git push origin feature/AmazingFeature`).
5. Submit a pull request.

## License

This project is licensed under the MIT License. See the [LICENSE.md](LICENSE.md) file for details.

---

Feel free to explore the project and make it your own! If you encounter any issues or have suggestions, please open an issue on the GitHub repository.

Thank you for visiting My Laravel Blog & Portfolio!
