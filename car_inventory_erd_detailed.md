# Car Inventory System - Detailed Entity Relationship Diagram

## Database Schema

### Users Table
| Column Name | Data Type | Constraints | Description |
|-------------|-----------|-------------|-------------|
| user_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each user |
| username | VARCHAR(50) | UNIQUE, NOT NULL | User's login username |
| password | VARCHAR(255) | NOT NULL | Hashed password for authentication |
| role | ENUM('admin', 'manager', 'user') | NOT NULL, DEFAULT 'user' | User's role in the system |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When the user account was created |

### Cars Table
| Column Name | Data Type | Constraints | Description |
|-------------|-----------|-------------|-------------|
| car_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each car |
| make | VARCHAR(50) | NOT NULL | Car manufacturer |
| model | VARCHAR(50) | NOT NULL | Car model name |
| year | INT | NOT NULL | Manufacturing year |
| vin | VARCHAR(17) | UNIQUE, NOT NULL | Vehicle Identification Number |
| color | VARCHAR(30) | NOT NULL | Car color |
| price | DECIMAL(10, 2) | NOT NULL | Selling price |
| quantity | INT | NOT NULL, DEFAULT 1 | Number of units available |
| status | ENUM('In Stock', 'Sold', 'On Hold', 'In Transit') | DEFAULT 'In Stock' | Current status of the car |
| image | VARCHAR(255) | NULL | Path to car image |
| description | TEXT | NULL | Detailed description of the car |
| added_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When the car was added to inventory |

### Customers Table
| Column Name | Data Type | Constraints | Description |
|-------------|-----------|-------------|-------------|
| customer_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each customer |
| first_name | VARCHAR(50) | NOT NULL | Customer's first name |
| last_name | VARCHAR(50) | NOT NULL | Customer's last name |
| email | VARCHAR(100) | UNIQUE, NOT NULL | Customer's email address |
| phone | VARCHAR(20) | NOT NULL | Customer's phone number |
| address | TEXT | NULL | Customer's address |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When the customer record was created |

### Sales Table
| Column Name | Data Type | Constraints | Description |
|-------------|-----------|-------------|-------------|
| sale_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each sale |
| car_id | INT | FOREIGN KEY (cars.car_id), NOT NULL | Reference to the car sold |
| customer_id | INT | FOREIGN KEY (customers.customer_id), NOT NULL | Reference to the customer |
| sale_price | DECIMAL(10, 2) | NOT NULL | Actual sale price |
| sale_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When the sale occurred |
| payment_method | ENUM('Cash', 'Credit Card', 'Bank Transfer', 'Other') | NOT NULL | Method of payment |
| notes | TEXT | NULL | Additional notes about the sale |

### Inventory_Logs Table
| Column Name | Data Type | Constraints | Description |
|-------------|-----------|-------------|-------------|
| log_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each log entry |
| car_id | INT | FOREIGN KEY (cars.car_id), NOT NULL | Reference to the car |
| user_id | INT | FOREIGN KEY (users.user_id), NOT NULL | Reference to the user who made the change |
| action | VARCHAR(50) | NOT NULL | Type of action (Added, Updated, Sold, etc.) |
| old_status | VARCHAR(50) | NULL | Previous status of the car |
| new_status | VARCHAR(50) | NULL | New status of the car |
| notes | TEXT | NULL | Additional notes about the change |
| log_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When the log entry was created |

## Relationships

1. **Users to Inventory Logs**: One-to-many relationship
   - A user can create multiple inventory logs
   - Each inventory log must be associated with exactly one user

2. **Cars to Inventory Logs**: One-to-many relationship
   - A car can have multiple inventory logs
   - Each inventory log must be associated with exactly one car

3. **Cars to Sales**: One-to-many relationship
   - A car can be involved in multiple sales (if quantity > 1)
   - Each sale must be associated with exactly one car

4. **Customers to Sales**: One-to-many relationship
   - A customer can make multiple purchases
   - Each sale must be associated with exactly one customer

## Business Rules

1. **User Roles**:
   - Admin: Full access to all features
   - Manager: Can manage inventory, view reports, and record sales
   - User: Basic access to view inventory

2. **Car Status**:
   - In Stock: Available for sale
   - Sold: Already purchased by a customer
   - On Hold: Reserved or temporarily unavailable
   - In Transit: Being delivered to the dealership

3. **Inventory Tracking**:
   - All changes to car status must be logged in the inventory_logs table
   - The quantity field tracks how many units of the same car are available

4. **Sales Process**:
   - When a car is sold, its status should be updated to "Sold"
   - The sale should be recorded in the sales table with the customer and sale details 