# PHP MySQL Docker Application

A simple PHP web application with MySQL database running in Docker containers.

## 📁 Project Structure

```
PHP-MYSQL-DOCKER/
├── sql/
│   └── init.sql          # Database initialization script
├── src/
│   ├── .env              # Environment variables
│   ├── crud.php          # CRUD operations
│   ├── db.php            # Database connection
│   └── index.php         # Main application file
├── .gitignore            # Git ignore rules
├── docker-compose.yml    # Docker services configuration
├── Dockerfile            # PHP container configuration
└── readme.md            # This file
```

## 🚀 Quick Start

### Prerequisites
- Docker
- Docker Compose

### Installation & Setup

1. **Clone the repository**
   ```bash
   git clone <your-repo-url>
   cd PHP-MYSQL-DOCKER
   ```

2. **Start the application**
   ```bash
   docker-compose up -d
   ```

3. **Access the application**
   - Web App: http://localhost:8080
   - MySQL: localhost:3306

## 🔧 Configuration

### Environment Variables
Edit the `.env` file in the `src/` directory:
```
DB_HOST=mysql
DB_NAME=your_database
DB_USER=your_username
DB_PASSWORD=your_password
```

### Database Setup
- The `init.sql` file automatically creates the database schema when containers start
- Modify `sql/init.sql` to customize your database structure

## 📝 Features

- **CRUD Operations**: Create, Read, Update, Delete functionality
- **MySQL Integration**: Persistent database storage
- **Docker Containerized**: Easy deployment and development
- **Environment Configuration**: Flexible configuration management

## 🛠️ Development

### Running in Development Mode
```bash
# Start containers
docker-compose up

# View logs
docker-compose logs -f

# Stop containers
docker-compose down
```

### Database Access
```bash
# Access MySQL container
docker-compose exec mysql mysql -u root -p

# Import SQL file
docker-compose exec mysql mysql -u root -p your_database < sql/init.sql
```

## 📦 Docker Services

- **PHP**: Apache with PHP 7.4+
- **MySQL**: MySQL 8.0 database server
- **Volumes**: Persistent data storage

## 🔍 Troubleshooting

### Common Issues

1. **Port already in use**
   ```bash
   # Change ports in docker-compose.yml
   ports:
     - "8081:80"  # Change 8080 to 8081
   ```

2. **Database connection failed**
   - Check `.env` file configuration
   - Ensure MySQL container is running
   - Verify database credentials

3. **Permission issues**
   ```bash
   # Fix file permissions
   sudo chown -R $USER:$USER .
   ```

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📧 Support

For questions or issues, please open an issue in the repository.

---

**Happy Coding! 🎉**