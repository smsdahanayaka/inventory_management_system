Here's a complete markdown file with all the steps to run a CodeIgniter 4 application, including database migrations:

```markdown
# How to Run CodeIgniter 4 Application

## Prerequisites
- PHP 7.4 or higher installed and added to PATH
- Composer installed
- MySQL/MariaDB or other supported database (optional)
- CodeIgniter 4 project files ready

## Installation Steps

1. **Clone or Download Project**
   ```bash
   git clone <repository-url>
   ```

2. **Navigate to Project Directory**
   ```bash
   cd path/to/project
   ```

3. **Install Dependencies**
   ```bash
   composer install
   ```

4. **Setup Environment**
   ```bash
   cp env .env
   ```

5. **Configure Application**
   Open the `.env` file and update these key settings:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   
   # Database configuration (if needed)
   database.default.hostname = localhost
   database.default.database = your_db_name
   database.default.username = your_db_user
   database.default.password = your_db_password
   database.default.DBDriver = MySQLi
   ```

## Running the Application

1. **Start Development Server**
   ```bash
   php spark serve
   ```
   This will start the server at `http://localhost:8080`

2. **Access the Application**
   Open your browser and visit:
   ```
   http://localhost:8080
   ```

## Database Migrations

1. **Create a Migration File**
   To create a new migration file for database changes:
   ```bash
   php spark make:migration MigrationName
   ```
   This will create a file in `app/Database/Migrations/`

2. **Edit the Migration File**
   Open the created migration file and define your schema changes in the `up()` and `down()` methods.

   Example:
   ```php
   public function up()
   {
       $this->forge->addField([
           'id' => [
               'type' => 'INT',
               'constraint' => 5,
               'unsigned' => true,
               'auto_increment' => true
           ],
           'username' => [
               'type' => 'VARCHAR',
               'constraint' => '100',
           ],
           // Add more fields as needed
       ]);
       $this->forge->addKey('id', true);
       $this->forge->createTable('users');
   }

   public function down()
   {
       $this->forge->dropTable('users');
   }
   ```

3. **Run Migrations**
   To execute all pending migrations:
   ```bash
   php spark migrate
   ```

4. **Rollback Migrations**
   To undo the last migration:
   ```bash
   php spark migrate:rollback
   ```

   To undo all migrations:
   ```bash
   php spark migrate:refresh
   ```

## Additional Commands

- **Show All Routes**
  ```bash
  php spark routes
  ```

- **Clear Cache**
  ```bash
  php spark cache:clear
  ```

- **Run Tests**
  ```bash
  php spark test
  ```

## Troubleshooting

- If you get permission errors, ensure your `writable` directory has proper permissions
- For database connection issues, verify your credentials in `.env`
- If you see "Page Not Found", check your routes configuration in `app/Config/Routes.php`
```