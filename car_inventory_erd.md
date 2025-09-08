# Car Inventory System - Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ inventory_logs : "creates"
    users {
        int user_id PK
        varchar username UK
        varchar password
        enum role
        timestamp created_at
    }
    
    cars ||--o{ inventory_logs : "has"
    cars ||--o{ sales : "included_in"
    cars {
        int car_id PK
        varchar make
        varchar model
        int year
        varchar vin UK
        varchar color
        decimal price
        int quantity
        enum status
        varchar image
        text description
        timestamp added_date
    }
    
    customers ||--o{ sales : "makes"
    customers {
        int customer_id PK
        varchar first_name
        varchar last_name
        varchar email UK
        varchar phone
        text address
        timestamp created_at
    }
    
    sales {
        int sale_id PK
        int car_id FK
        int customer_id FK
        decimal sale_price
        timestamp sale_date
        enum payment_method
        text notes
    }
    
    inventory_logs {
        int log_id PK
        int car_id FK
        int user_id FK
        varchar action
        varchar old_status
        varchar new_status
        text notes
        timestamp log_date
    }
```

## Table Descriptions

### Users
Stores information about system users with different roles (admin, manager, user).

### Cars
Contains details about vehicles in the inventory, including make, model, year, VIN, price, and status.

### Customers
Stores information about customers who purchase vehicles.

### Sales
Records transactions between customers and cars, including sale price and payment method.

### Inventory Logs
Tracks changes to car inventory, including status changes and who made the changes.

## Relationships

1. **Users to Inventory Logs**: One-to-many relationship. A user can create multiple inventory logs.
2. **Cars to Inventory Logs**: One-to-many relationship. A car can have multiple inventory logs.
3. **Cars to Sales**: One-to-many relationship. A car can be involved in multiple sales (if quantity > 1).
4. **Customers to Sales**: One-to-many relationship. A customer can make multiple purchases. 