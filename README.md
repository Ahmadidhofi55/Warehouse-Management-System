# 📦 Warehouse Management System (WMS)

A comprehensive Warehouse Management System (WMS) built using the Laravel framework. This application is designed to manage the entire inventory lifecycle, from receiving goods (Inbound) and dispatching goods (Outbound), to real-time stock tracking, and precise product location lookup within the warehouse.

-----

## 📋 Table of Contents

  * [Key Features](#key-features)
  * [Tech Stack](#tech-stack)
  * [Module & Database Structure](#module--database-structure)
  * [User Roles](#user-roles)
  * [Installation](#installation)
  * [Key Routes](#key-routes)

-----

## ✨ Key Features

  * **Role-Based Dashboard:** Distinct dashboard views for Admin, Manager, and Staff, displaying relevant KPIs and tasks tailored to their respective roles.
  * **Inbound Order Management:** Track incoming orders from suppliers. Staff can process goods reception, which automatically **increases** product `stock_quantity`.
  * **Outbound Order Management:** Manage outgoing orders to customers. Staff follow a workflow of **Picking -> Packed -> Shipped**, which automatically **decreases** product `stock_quantity`.
  * **Product Location Tracking:** The system precisely tracks where each product is stored using a `ProductLocation` model linked to a `Warehouse`, `Rack Number`, and `Shelf Code`.
  * **Product Location Lookup:** A dedicated search interface for staff to quickly find the specific warehouse, rack, and shelf where a product is stored.
  * **Real-time Stock Management:** A centralized product list with `stock_quantity` updated in real-time by Inbound and Outbound processes.
  * **Stock Opname (Manual Adjustment):** A module for staff to perform physical counts and submit stock adjustments directly to product `stock_quantity`.
  * **Master Data Management:** (Implicitly for Admin/Manager) Ability to manage core data such as Products, Warehouses, Suppliers, and Customers.

-----

## 💻 Tech Stack

  * **Framework:**	<code><img width="25" src="https://raw.githubusercontent.com/marwin1991/profile-technology-icons/refs/heads/main/icons/php_(elephpant).png" alt="php (elephpant)" title="php (elephpant)"/></code> 	<code><img width="25" src="https://raw.githubusercontent.com/marwin1991/profile-technology-icons/refs/heads/main/icons/laravel.png" alt="Laravel" title="Laravel"/></code>
  * **Database:** <code><img width="25" src="https://raw.githubusercontent.com/marwin1991/profile-technology-icons/refs/heads/main/icons/mysql.png" alt="MySQL" title="MySQL"/></code>
  * **Frontend:**  <code><img width="25" src="https://raw.githubusercontent.com/marwin1991/profile-technology-icons/refs/heads/main/icons/bootstrap.png" alt="Bootstrap" title="Bootstrap"/></code> 	<code><img width="25" src="https://raw.githubusercontent.com/marwin1991/profile-technology-icons/refs/heads/main/icons/javascript.png" alt="JavaScript" title="JavaScript"/></code>
  * **Libraries:** jQuery, DataTables (for interactive tables)

-----

## 🗃️ Module & Database Structure

The application is built around several key Eloquent models:

### 1\. Products & Locations

  * **`Product`**: `products` table
      * Stores core product data such as `sku`, `name`, `stock_quantity`, `min_stock_level`.
      * Has a `hasMany` relationship to `ProductLocation`.
  * **`Warehouse`**: `warehouses` table
      * Stores warehouse data (`warehouse_code`, `warehouse_name`, `address`).
  * **`ProductLocation`**: `product_locations` table
      * This is the crucial model linking products to their physical storage locations.
      * Contains `product_id`, `warehouse_id`, `rack_number`, `shelf_code`, `special_notes`.

### 2\. Inbound Transactions

  * **`InboundOrder`**: `inbound_orders` table
      * Records the header of incoming orders from a `Supplier`.
      * Includes `supplier_id`, `expected_date`, `status` ('Pending', 'Receiving', 'Completed').
      * Has a `hasMany` relationship to `InboundOrderDetail` (via `details()` function).
  * **`InboundOrderDetail`**: `inbound_order_details` table
      * Records the line items of an inbound order.
      * Contains `product_id`, `quantity_expected`, `quantity_received`.

### 3\. Outbound Transactions

  * **`OutboundOrder`**: `outbound_orders` table
      * Records the header of outgoing orders to a `Customer`.
      * Includes `customer_id`, `order_date`, `shipping_date`, `status` ('Pending', 'Picking', 'Packed', 'Shipped').
      * Has a `hasMany` relationship to `OutboundOrderDetail` (via `details()` function).
  * **`OutboundOrderDetail`**: `outbound_order_details` table
      * Records the line items of an outbound order.
      * Contains `product_id`, `quantity_ordered`.

-----

## 👥 User Roles

The application is designed for three primary roles, managed by a `role` middleware:

  * **Admin:** Full access to the system, including configuration and master data management (Products, Warehouses, Categories, Users).
  * **Manager:** Oversees warehouse operations, views analytical dashboards (critical stock, inventory turnover), and manages orders.
  * **Staff:** Primary warehouse operators. Their access is focused on task execution:
      * `staff/dashboard`: View daily tasks (Today's Inbound & Outbound).
      * `staff/inbound-orders`: Process goods reception.
      * `staff/outbound-orders`: Process picking, packing, and shipping.
      * `staff/product-stock`: View the current list of product stock.
      * `staff/stock-opname`: Perform manual stock adjustments.
      * `staff/product-location`: Search for product storage locations.

-----

## 🚀 Installation

1.  **Clone the repository:**

    ```bash
    git clone [https://your-repository-url.git](https://your-repository-url.git)
    cd wms-project
    ```

2.  **Install PHP dependencies:**

    ```bash
    composer install
    ```

3.  **Create `.env` file:**

    ```bash
    cp .env.example .env
    ```

4.  **Generate Application Key:**

    ```bash
    php artisan key:generate
    ```

5.  **Configure Database:**
    Open the `.env` file and set up your database credentials (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).

6.  **Run Migrations:**
    This command will create all the tables we've defined (`products`, `warehouses`, `inbound_orders`, `outbound_orders`, `product_locations`, etc.).

    ```bash
    php artisan migrate
    ```

7.  **Run Seeders (Optional):**
    If you have database seeders to populate initial data (e.g., creating an admin user or dummy products).

    ```bash
    php artisan db:seed
    ```

8.  **Install Frontend Dependencies:**

    ```bash
    npm install
    npm run dev
    ```

9.  **Start Local Server:**

    ```bash
    php artisan serve
    ```

    Your application will now be running at `http://127.0.0.1:8000`.

-----

## 🔑 Key Routes

This section outlines the primary routes available in the application, categorized by access level.

### 1\. Public Routes

These routes are accessible to all users, even those who are not logged in.

* **`/`**: Application homepage.
* **`/login`**: Displays the login form.

### 2\. Authenticated User Routes (General Access)

These routes are accessible to any user who is logged into the system, regardless of their specific role.

* **`/logout` (POST)**: Logs the authenticated user out.
* **`/profile`**: Displays the authenticated user's profile.
* **`/profile/edit`**: Displays the form to edit the authenticated user's profile.
* **`/profile` (PATCH)**: Updates the authenticated user's profile.
* **`/profile` (DELETE)**: Deletes the authenticated user's account.

### 3\. Admin Routes (`/admin/*`)

These routes are restricted to users with the `admin` role and typically involve system configuration and master data management.

* **`/admin/dashboard`**: Admin control panel and overview.
* **`/admin/products`**: Product management list.
* **`/admin/products/create`**: Form to add a new product.
* **`/admin/products/{product}`**: View a specific product's details.
* **`/admin/products/{product}/edit`**: Form to edit a specific product.
* **`/admin/products` (POST)**: Store a new product.
* **`/admin/products/{product}` (PUT/PATCH)**: Update a specific product.
* **`/admin/products/{product}` (DELETE)**: Delete a specific product.
* **`/admin/warehouses`**: Warehouse management list.
* **`/admin/warehouses/create`**: Form to add a new warehouse.
* **`/admin/warehouses/{warehouse}`**: View a specific warehouse's details.
* **`/admin/warehouses/{warehouse}/edit`**: Form to edit a specific warehouse.
* **`/admin/warehouses` (POST)**: Store a new warehouse.
* **`/admin/warehouses/{warehouse}` (PUT/PATCH)**: Update a specific warehouse.
* **`/admin/warehouses/{warehouse}` (DELETE)**: Delete a specific warehouse.
* **`/admin/categories`**: Product categories management (similar CRUD routes as products/warehouses).
* **`/admin/suppliers`**: Supplier management (similar CRUD routes).
* **`/admin/customers`**: Customer management (similar CRUD routes).
* **`/admin/users`**: User management (list, create, edit, delete users, assign roles).
* **`/admin/reports`**: Access to various system-wide reports and analytics.
* **`/admin/settings`**: Application general settings.

### 4\. Manager Routes (`/manager/*`)

These routes are restricted to users with the `manager` role and typically involve oversight, reporting, and operational management.

* **`/manager/dashboard`**: Manager's operational dashboard.
* **`/manager/inbound-overview`**: Overview of all inbound orders (read-only for managers).
* **`/manager/outbound-overview`**: Overview of all outbound orders (read-only for managers).
* **`/manager/critical-stock`**: Report on products with critical stock levels.
* **`/manager/audit-log`**: View system audit trails (if implemented).
* **`/manager/stock-opname-approvals`**: Review and approve stock adjustments (if an approval workflow is in place).

### 5\. Staff Routes (`/staff/*`)

These routes are restricted to users with the `staff` role and are focused on daily warehouse operations.

* **`/staff/dashboard`**: Staff's daily tasks and operational overview.
* **`/staff/inbound-orders`**: List of inbound orders.
* **`/staff/inbound-orders/{id}`**: View details of a specific inbound order.
* **`/staff/inbound-