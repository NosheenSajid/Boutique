# Clothing Store
## Project Report

**A self-hosted online clothing storefront and administration system**

| Report detail | Information |
|---|---|
| Project | Clothing Store |
| Developer | Nosheen Sajid |
| Institution | [Institution / department] |
| Supervisor | [Supervisor name] |
| Academic session | [Session / year] |
| Submission date | [Date] |

> **Preparation note:** Replace bracketed fields with approved academic details. This report describes the code currently in this repository; it does not claim that unexecuted tests, approvals, or plagiarism checks have been completed.

## Approval Certificate

This is to certify that the project report entitled **“Clothing Store”**, submitted by **Nosheen Sajid**, is an account of project work completed under the supervision of **[Supervisor name]** at **[Institution / department]**. To the best of the undersigned's knowledge, the work is suitable for submission toward **[degree / course requirement]**, subject to the institution's review and approval.

| Role | Name | Signature | Date |
|---|---|---|---|
| Project supervisor | [Name] | __________________ | __________ |
| Department representative | [Name] | __________________ | __________ |
| External examiner (if applicable) | [Name] | __________________ | __________ |

## Dedication

This project is dedicated to my family, teachers, and everyone whose encouragement and support helped me pursue my studies and complete this work.

## Acknowledgement

I am grateful to **[supervisor name]** for guidance and feedback, to the faculty of **[institution / department]** for the learning environment, and to my family and friends for their support. I also acknowledge the maintainers of PHP, MySQL, Apache, and the other open-source tools used to build and run this project.

## Abstract

Clothing Store is a self-hosted web application intended to give a small clothing retailer a customizable online storefront and a basic administrative workspace. It is implemented primarily in procedural PHP, with MySQL or MariaDB persistence through PDO, HTML templates, page-specific CSS, and limited page-specific JavaScript. The customer-facing site supports product discovery, category filtering, search and sorting, product details, session-based shopping carts, customer registration and login, wishlists, checkout, order history, and product reviews. The administration area supports an owner and assistant account model, product and image management, order review and status updates, and account settings.

The relational database stores customer and administrator accounts, catalog data, carts, wishlists, orders, order-item snapshots, coupons, and reviews. Checkout creates an order and its line items in a database transaction, reduces stock, and empties the cart. The application records a selected payment method but does not connect to a payment processor. The report documents the implemented system, its requirements and design, and a manual verification plan. No automated test suite or measured performance results are included in the repository; test outcomes in this report are therefore marked as not executed rather than presented as successful.

**Keywords:** e-commerce, clothing store, PHP, MySQL, PDO, shopping cart, order management

## Table of Contents

- [Front Matter](#front-matter)
- [Chapter 1: Introduction](#chapter-1-introduction)
- [Chapter 2: Literature Review](#chapter-2-literature-review)
- [Chapter 3: Requirement Analysis](#chapter-3-requirement-analysis)
- [Chapter 4: System Design](#chapter-4-system-design)
- [Chapter 5: Implementation](#chapter-5-implementation)
- [Chapter 6: Testing and Evaluation](#chapter-6-testing-and-evaluation)
- [Chapter 7: Conclusion and Future Work](#chapter-7-conclusion-and-future-work)
- [References](#references)
- [Appendices](#appendices)

## List of Figures

1. [Figure 3.1: Use-case overview](#figure-31-use-case-overview)
2. [Figure 4.1: Application architecture](#figure-41-application-architecture)
3. [Figure 4.2: Conceptual entity-relationship diagram](#figure-42-conceptual-entity-relationship-diagram)
4. [Figure 4.3: Order placement data flow](#figure-43-order-placement-data-flow)
5. [Figure 4.4: Logical module diagram](#figure-44-logical-module-diagram)
6. [Figure 4.5: Storefront sitemap](#figure-45-storefront-sitemap)
7. [Figure 4.6: Landing page screenshot](#figure-46-landing-page-screenshot)
8. [Figure 4.7: Product catalog screenshot](#figure-47-product-catalog-screenshot)
9. [Figure 4.8: Admin overview screenshot](#figure-48-admin-overview-screenshot)

## List of Tables

1. [Table 2.1: Comparative analysis](#table-21-comparative-analysis)
2. [Table 3.1: Functional requirements](#table-31-functional-requirements)
3. [Table 3.2: Non-functional requirements](#table-32-non-functional-requirements)
4. [Table 3.3: Use-case descriptions](#table-33-use-case-descriptions)
5. [Table 3.4: Local development requirements](#table-34-local-development-requirements)
6. [Table 4.1: Principal database entities](#table-41-principal-database-entities)
7. [Table 6.1: Manual test cases and execution status](#table-61-manual-test-cases-and-execution-status)

## List of Abbreviations

| Abbreviation | Meaning |
|---|---|
| CSRF | Cross-Site Request Forgery |
| CSS | Cascading Style Sheets |
| DBMS | Database Management System |
| DFD | Data Flow Diagram |
| ER | Entity-Relationship |
| HTML | HyperText Markup Language |
| HTTP / HTTPS | HyperText Transfer Protocol / Secure |
| IDE | Integrated Development Environment |
| MIME | Multipurpose Internet Mail Extensions |
| MVC | Model-View-Controller |
| PDO | PHP Data Objects |
| PHP | PHP: Hypertext Preprocessor |
| PKR | Pakistani Rupee |
| SQL | Structured Query Language |
| UAT | User Acceptance Testing |
| UI | User Interface |
| URL | Uniform Resource Locator |
| XAMPP | Cross-platform Apache, MariaDB/MySQL, PHP, and Perl development environment |

# Chapter 1: Introduction

## 1.1 Introduction

Online retail lets customers explore products and submit orders without visiting a physical shop. A small retailer may want control over the presentation, workflows, and data of its storefront without depending entirely on a hosted commerce platform. Clothing Store provides a codebase for that purpose: a public catalog and customer shopping experience alongside a separate administration area.

The application is designed as a locally deployable PHP and MySQL project. Visitors can browse active products, search and sort the catalog, and manage a cart. Customers can create accounts to use account-specific features such as wishlists and order history. Store staff can manage the catalog and update order statuses through role-protected admin pages.

## 1.2 Problem Statement

Small retailers need a straightforward way to present products, receive customer orders, and maintain product and fulfillment information. Manual communication and record keeping can make product availability, order details, and customer follow-up harder to coordinate. Hosted services can offer a ready-made alternative, but may impose pricing, platform, or customization constraints.

The project addresses this need by providing a self-hosted starting point that combines a storefront, basic customer account functionality, order capture, and store administration. It is not a complete managed commerce service: the operator must configure and host it, maintain the database, and provide any payment processing or production operations not included in the code.

## 1.3 Objectives

- Provide a responsive storefront for browsing and searching clothing products.
- Support customer registration, login, account details, wishlists, and order history.
- Allow customers to manage a cart and submit an order with delivery details.
- Give authorized staff tools to manage products, product images, and order statuses.
- Store core customer, catalog, cart, and order data in a relational database.
- Use shared PHP helpers, PDO, session authentication, and CSRF-related form protection as implementation foundations.
- Document installation, system design, verification scenarios, and known limitations.

## 1.4 Scope of the Project

**Included:** customer storefront pages; active product catalog and product details; catalog search, categories, and sorting; session/account cart operations; customer registration and login; wishlist; checkout and order creation; order history/details; product reviews; customer/admin password reset flows; admin sign-in and role checks; product image management; admin product, order, and account pages.

**Not included as implemented services:** online card authorization or payment settlement; shipping-carrier integration; a hosted deployment or operational service; a documented automated test suite or CI/CD pipeline; a verified production security or load certification. A coupons table exists in the schema, but a complete customer-facing coupon redemption workflow is not established by the current project documentation.

## 1.5 Motivation

The project offers a hands-on example of how a small retail workflow can be represented across web pages, server-side request handling, authentication, and a relational schema. Self-hosting also gives a developer direct access to the code and configuration, which can make the system easier to study and adapt. That control comes with responsibility for installation, security review, backups, upgrades, and ongoing operation.

## 1.6 Tools and Technologies

| Area | Technology / project choice |
|---|---|
| Server-side application | Procedural PHP (README specifies PHP 8 or later) |
| Database | MySQL or MariaDB |
| Database access | PDO with the MySQL driver |
| Web server for local setup | Apache through XAMPP |
| Markup and presentation | HTML and page-specific CSS |
| Client-side behavior | JavaScript for selected admin interactions |
| Local development | Windows/XAMPP is documented; VS Code and phpMyAdmin are optional tools |
| Currency configuration | PKR in `config/config.php` |

# Chapter 2: Literature Review

## 2.1 Existing Systems

Small online stores are commonly implemented using one of three broad approaches:

1. **Hosted commerce platforms** provide managed hosting and packaged storefront functionality. Their convenience can reduce setup work, while customization, recurring fees, and platform-specific constraints vary by provider and plan.
2. **Content-management-system commerce extensions** add product and checkout features to a broader publishing platform. They can provide an extension ecosystem, but require platform, extension, and hosting maintenance.
3. **Custom/self-hosted applications**, such as this project, let the operator inspect and change the application code and data model. They require more technical responsibility for updates, deployment, security, and service integrations.

This comparison is general background, not a feature-by-feature evaluation of named products or their current pricing.

## 2.2 Comparative Analysis

| Criterion | Hosted commerce service | CMS with commerce extension | Clothing Store project |
|---|---|---|---|
| Hosting and operations | Commonly bundled or managed by provider | Usually arranged and maintained by site operator | Operator provides PHP/MySQL hosting and maintenance |
| Customization | Governed by provider features and plan | Extended through themes and plugins | Source code and local configuration can be modified |
| Core store workflows | Typically provided as a managed feature set | Depends on installed platform and extensions | Catalog, cart, order capture, and admin workflows are in project code |
| Payment processing | Depends on enabled provider integrations | Depends on configured extensions/providers | Selected method is recorded; no payment processor is integrated |
| Maintenance responsibility | Shared with provider according to service | Primarily site operator | Primarily project operator |
| Evidence available here | Not evaluated against a specific vendor | Not evaluated against a specific installation | Repository source and README |

## 2.3 Gap Analysis

The target gap is between needing a modifiable small-store workflow and adopting a full managed platform. The project supplies a foundation for product discovery, order capture, and basic administration, but does not remove the need for technical operations. In particular, payment processing, deployment hardening, automated regression coverage, and operational monitoring remain outside the verified feature set. Consequently, it is best understood as an educational or customizable baseline rather than a turnkey production platform.

## 2.4 Proposed System

The proposed system is a PHP storefront connected to a MySQL/MariaDB database through PDO. Customer and admin requests are served by PHP pages. Shared includes provide configuration, database access, templates, session/authentication helpers, CSRF helpers, and common business functions. The database holds catalog, account, cart, wishlist, and order records. Product images are stored under the application's upload directory. An administrator can maintain products and update order fulfillment status.

# Chapter 3: Requirement Analysis

## 3.1 Functional Requirements

**Table 3.1: Functional requirements**

| ID | Requirement | Primary actor | Current implementation |
|---|---|---|---|
| FR-01 | Display a storefront and active product catalog | Visitor | Home and shop pages |
| FR-02 | Search, filter by available category, and sort products | Visitor | Catalog query parameters |
| FR-03 | Display product details, images, price, and stock information | Visitor | Product page |
| FR-04 | Add products to a cart, change quantity, and remove items | Visitor / customer | Session or account-associated cart operations |
| FR-05 | Register, log in, log out, and update customer account details | Customer | Customer account pages |
| FR-06 | Add and view saved products | Customer | Wishlist page and actions require sign-in |
| FR-07 | Submit checkout contact and delivery details and select a payment method | Visitor / customer | Checkout records method; does not process payment |
| FR-08 | Create an order, save item snapshots, reduce stock, and clear the cart | System | Checkout transaction |
| FR-09 | View order history and order details | Customer | Orders and order-details pages |
| FR-10 | Submit a product review | Customer | Product review data and application flow |
| FR-11 | Register and authenticate store administrators | Admin | Admin pages |
| FR-12 | Restrict assistant-account management to the owner role | Owner / assistant | Admin role helper and account page |
| FR-13 | Create and manage products, prices, stock, and product images | Admin | Admin products page |
| FR-14 | Review orders and update permitted order statuses | Admin | Admin orders page |
| FR-15 | Request customer and admin password resets | Customer / admin | Separate reset flows and token tables created by helpers |

## 3.2 Non-Functional Requirements

**Table 3.2: Non-functional requirements**

| ID | Requirement / quality goal | Notes |
|---|---|---|
| NFR-01 | Maintainability | Shared includes and page-specific assets provide a simple organization; the application is primarily procedural rather than a framework-based MVC system. |
| NFR-02 | Data integrity | Relational foreign keys, unique keys, indexes, and checkout transaction logic protect important relationships and order writes. |
| NFR-03 | Security baseline | Password hashing, session authentication, role checks, prepared PDO statements, output escaping, and CSRF-related helpers are present; deployment still requires a security review. |
| NFR-04 | Usability | Customer and admin workflows are separated into task-oriented pages with page-specific styling. |
| NFR-05 | Compatibility | Local setup documentation calls for PHP 8 or later, Apache, and MySQL/MariaDB with PDO MySQL enabled. Exact versions are not pinned in a manifest. |
| NFR-06 | Performance | No response-time, throughput, or load-test target or result is provided. Production performance must be measured on the target host and dataset. |
| NFR-07 | Availability and recovery | The operator must arrange hosting reliability and backups; no backup/restore service is included in the application. |
| NFR-08 | Privacy | Customer and order data are stored in the operator's database; access, retention, notice, and regulatory requirements must be handled by the deploying organization. |

## 3.3 Use Case Diagram

**Figure 3.1: Use-case overview**

```mermaid
flowchart LR
    Visitor[Visitor]
    Customer[Customer]
    Assistant[Admin assistant]
    Owner[Store owner]
    Store((Browse catalog))
    Cart((Manage cart))
    Account((Register / sign in))
    Checkout((Place order))
    History((View orders))
    Wishlist((Manage wishlist))
    Review((Review product))
    Admin((Manage products))
    Fulfill((Update order status))
    Team((Manage assistant accounts))

    Visitor --> Store
    Visitor --> Cart
    Visitor --> Account
    Visitor --> Checkout
    Customer --> Store
    Customer --> Cart
    Customer --> Checkout
    Customer --> History
    Customer --> Wishlist
    Customer --> Review
    Assistant --> Admin
    Assistant --> Fulfill
    Owner --> Admin
    Owner --> Fulfill
    Owner --> Team
```

The diagram presents the main actors and use cases rather than every page action. Checkout is available to a visitor as well as a signed-in customer; the order may have a nullable customer account reference.

## 3.4 Use Case Descriptions

**Table 3.3: Use-case descriptions**

| Use case | Preconditions | Main flow | Result / exception |
|---|---|---|---|
| Browse and search catalog | Store is running and products are available | Visitor opens the catalog, selects a category or sort order, and optionally enters a search term | Matching active products are displayed; an empty result may be shown |
| Manage cart | A product is available | Visitor adds product(s), changes quantity, or removes a line | Cart contents and calculated subtotal are updated |
| Place order | Cart contains items; checkout details are valid | Customer/visitor enters contact and shipping details, chooses an accepted payment method, and submits the form | Order and item snapshots are inserted; stock is reduced; cart is cleared; invalid data or unavailable stock prevents a successful order |
| Manage wishlist | Customer is signed in | Customer saves or removes a product and opens the wishlist | Wishlist is associated with that customer |
| Manage products | Admin is signed in | Admin creates or edits product data and may upload an image | Catalog record and image reference are saved; upload validation can reject an unsupported or oversized file |
| Fulfill order | Admin is signed in and an order exists | Admin reviews orders and selects an allowed status | Order status and update timestamp are changed |
| Manage assistants | Store owner is signed in | Owner creates or manages an assistant account | Assistant access is managed; a non-owner is redirected and shown an error |

## 3.5 System Requirements (Hardware / Software)

The repository specifies the required software but does not publish a tested minimum hardware profile. The following table separates documented software prerequisites from hardware capacity that must be selected for the intended host.

**Table 3.4: Local development requirements**

| Component | Requirement |
|---|---|
| Operating system | Windows is used in the documented XAMPP setup; compatible PHP/Apache/MySQL hosting may be used elsewhere |
| Web server | Apache; XAMPP is the documented local bundle |
| PHP | PHP 8 or later, with PDO MySQL enabled |
| Database server | MySQL or MariaDB |
| Database client | phpMyAdmin or another MySQL-compatible client for importing `database/schema.sql` |
| Browser | Current browser with HTML/CSS/JavaScript support |
| Hardware | No minimum CPU, memory, or storage has been established; size host resources for expected traffic, images, and database growth |
| Optional development tools | VS Code, Git, and browser developer tools |

# Chapter 4: System Design

## 4.1 System Architecture

**Figure 4.1: Application architecture**

```mermaid
flowchart TB
    Browser[Customer or admin browser]
    Pages[PHP page controllers and HTML templates]
    Shared[Shared includes: configuration, auth, CSRF, helpers, headers]
    PDO[PDO MySQL driver]
    DB[(MySQL / MariaDB)]
    Images[uploads/products]
    CSS[Page-specific CSS and selected JavaScript]

    Browser <-->|HTTP requests and responses| Pages
    Pages --> Shared
    Pages --> PDO
    Shared --> PDO
    PDO <-->|SQL queries| DB
    Pages --> Images
    Browser --> CSS
```

The architecture is a small server-rendered PHP application, not a separately deployed frontend/API system. The database connection is configured in `config/database.php`; application settings such as the base URL and currency are in `config/config.php`. The connection code uses local-development defaults and must be configured for the deployment environment.

## 4.2 ER Diagram

**Figure 4.2: Conceptual entity-relationship diagram**

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS o|--o{ CART : owns
    CART ||--o{ CART_ITEMS : contains
    PRODUCTS ||--o{ CART_ITEMS : selected
    USERS ||--o| WISHLISTS : owns
    WISHLISTS ||--o{ WISHLIST_ITEMS : contains
    PRODUCTS ||--o{ WISHLIST_ITEMS : saved
    CATEGORIES o|--o{ PRODUCTS : classifies
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS o|--o{ ORDER_ITEMS : snapshot_source
    USERS ||--o{ PRODUCT_REVIEWS : writes
    PRODUCTS ||--o{ PRODUCT_REVIEWS : receives

    USERS {
        int id PK
        string name
        string email UK
        string password
        string phone
        string address
    }
    ADMINS {
        int id PK
        string name
        string email UK
        string password
        enum role
        int created_by FK
    }
    CATEGORIES {
        int id PK
        string name
        string slug UK
        boolean status
    }
    PRODUCTS {
        int id PK
        int category_id FK
        string name
        string slug UK
        decimal price
        decimal sale_price
        int stock
        string sku UK
    }
    PRODUCT_IMAGES {
        int id PK
        int product_id FK
        string image
        int sort_order
    }
    CART {
        int id PK
        int user_id FK
        string session_id
    }
    CART_ITEMS {
        int id PK
        int cart_id FK
        int product_id FK
        int quantity
    }
    WISHLISTS {
        int id PK
        int user_id FK
    }
    WISHLIST_ITEMS {
        int id PK
        int wishlist_id FK
        int product_id FK
    }
    ORDERS {
        int id PK
        int user_id FK
        string order_number UK
        decimal subtotal
        decimal shipping_cost
        decimal total
        string payment_method
        enum status
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        string product_name
        decimal product_price
        int quantity
        decimal subtotal
    }
    PRODUCT_REVIEWS {
        int id PK
        int product_id FK
        int user_id FK
        int rating
        string comment
    }
```

The database schema also defines `coupons`. Customer and administrator password-reset token tables are created by application helper functions when needed rather than appearing in `database/schema.sql`. Cart ownership may use a customer ID or a session ID. An order can be associated with a customer or remain guest-associated; order items keep product name and price snapshots. The `admins.created_by` field is present in the schema, but is not declared as a database foreign key.

## 4.3 Data Flow Diagram

**Figure 4.3: Order placement data flow**

```mermaid
flowchart LR
    Customer[Customer or visitor]
    Checkout[Checkout page]
    Cart[(Cart and cart items)]
    Product[(Products and stock)]
    Order[(Orders)]
    Lines[(Order items)]
    Result[Order details page]

    Customer -->|Contact, address, payment choice| Checkout
    Cart -->|Current items and quantities| Checkout
    Checkout -->|Validate CSRF and required fields| Checkout
    Checkout -->|Begin transaction, insert order| Order
    Checkout -->|Check and decrement stock| Product
    Checkout -->|Insert item snapshots| Lines
    Checkout -->|Remove submitted cart items| Cart
    Order --> Result
    Lines --> Result
    Result -->|Order confirmation| Customer
```

The order write is transaction-based: if an item cannot be reserved at the requested quantity or a database operation fails, the transaction is rolled back. Checkout calculates a flat PKR 500 shipping charge for a non-empty cart in the current page logic. This differs from the free-delivery threshold stated in the configured announcement and should be reconciled before deployment.

## 4.4 Class Diagram

The source is procedural PHP and does not define application domain classes. To avoid implying that classes exist in the code, the diagram below is a **logical module diagram** showing responsibilities instead of PHP class declarations.

**Figure 4.4: Logical module diagram**

```mermaid
classDiagram
    class CustomerPages {
        register
        login
        catalog
        product
        cart
        checkout
        orders
    }
    class AdminPages {
        adminLogin
        dashboard
        productManagement
        orderManagement
        accountManagement
    }
    class SharedIncludes {
        databaseBootstrap
        sessionHelpers
        authentication
        CSRFHelpers
        templates
    }
    class RelationalDatabase {
        users
        admins
        products
        carts
        orders
        reviews
    }
    class FileStorage {
        productUploads
    }

    CustomerPages ..> SharedIncludes : uses
    AdminPages ..> SharedIncludes : uses
    SharedIncludes ..> RelationalDatabase : PDO
    CustomerPages ..> RelationalDatabase : reads and writes
    AdminPages ..> RelationalDatabase : reads and writes
    AdminPages ..> FileStorage : saves product images
```

## 4.5 Database Design

**Table 4.1: Principal database entities**

| Entity / table | Purpose | Important relationships or constraints |
|---|---|---|
| `users` | Customer profiles and credentials | Unique email; referenced by carts, wishlists, orders, and reviews |
| `admins` | Admin profiles, credentials, and role | Unique email; owner/assistant role; optional creator reference |
| `categories` | Catalog groupings | Unique slug; products may have a nullable category |
| `products` | Product description, prices, inventory, and primary image | Unique slug and optional unique SKU; indexed category and status |
| `product_images` | Additional product image records | Cascades when product is deleted |
| `cart`, `cart_items` | Customer/session cart and lines | Unique product per cart; item references product and cart |
| `wishlists`, `wishlist_items` | Customer saved products | One wishlist per user; unique product per wishlist |
| `coupons` | Coupon definitions and usage-related fields | Unique code; no complete redemption flow is asserted here |
| `orders`, `order_items` | Order header and immutable item detail snapshots | Order number unique; order items cascade with order; product reference nullable |
| `product_reviews` | Customer product ratings and comments | One review per product per user |
| Reset-token tables | Short-lived account recovery token storage | Created by shared functions when the relevant flow runs |

The schema uses InnoDB, `utf8mb4`, foreign keys, timestamps, and selected indexes. Deletion behavior is chosen by relationship: some dependent records cascade, while product references on historical order lines and customer references on orders can be set to `NULL`. These behaviors preserve historical order information while allowing referenced accounts or products to be removed.

## 4.6 Wireframes / UI Design

The UI is implemented as server-rendered pages, with matching page-specific stylesheets in `assets/css/`. Storefront and admin layouts use shared header/footer includes. The repository includes screenshots illustrating representative pages; they document appearance, not an interactive prototype.

### Landing page

**Figure 4.6: Landing page screenshot**

![Clothing Store landing page](../store%20images/landing%20page.png)

### Product catalog

**Figure 4.7: Product catalog screenshot**

![Clothing Store product catalog](../store%20images/catalog.png)

### Admin overview

**Figure 4.8: Admin overview screenshot**

![Clothing Store admin overview](../store%20images/admin%20overview.png)

## 4.7 Sitemap

**Figure 4.5: Storefront sitemap**

```mermaid
flowchart TD
    Home[index.php]
    Home --> Shop[shop.php]
    Home --> About[about.php]
    Home --> Contact[contact.php]
    Shop --> Product[product.php]
    Product --> Cart[cart.php]
    Shop --> Wishlist[wishlist.php]
    Cart --> Checkout[checkout.php]
    Checkout --> Details[order-details.php]
    Details --> Orders[orders.php]
    Home --> Register[register.php]
    Home --> Login[login.php]
    Login --> Account[account.php]
    Login --> Forgot[forgot-password.php]
    Account --> Logout[logout.php]
    Orders --> Details
    Admin[admin/admin-login.php] --> Dashboard[admin/admin-dashboard.php]
    Dashboard --> Products[admin/admin-products.php]
    Dashboard --> AdminOrders[admin/admin-orders.php]
    Dashboard --> AdminAccount[admin/admin-account.php]
    Admin --> AdminForgot[admin/admin-forgot-password.php]
```

# Chapter 5: Implementation

## 5.1 Development Environment

The README documents a local Windows development setup with XAMPP, Apache, MySQL/MariaDB, and PHP 8 or later. The project is placed under `C:\xampp\htdocs\clothing-store`; `config/config.php` sets the local base URL, and `config/database.php` contains local database connection defaults. The database itself must be populated by importing `database/schema.sql`; the connection script creates the database if absent but does not import the schema. VS Code, phpMyAdmin, Git, and browser developer tools are optional.

No Composer or npm manifest, frontend build step, or project test runner is present in the documented setup.

## 5.2 Frontend Implementation

PHP files render HTML and handle form submissions. CSS is organized by page under `assets/css/`; JavaScript is present for selected admin interactions. Shared templates provide common site structure. Product and other database-backed values are rendered into pages, with output escaping used in application templates. This is a server-rendered approach rather than a separate single-page application.

## 5.3 Backend Implementation

PHP page scripts coordinate request validation, session state, queries, and HTML output. `includes/functions.php` contains shared operations such as redirects, flash messages, cart/wishlist helpers, and reset-token helpers. `includes/auth.php` and `includes/admin-auth.php` expose customer and admin session helpers, including the owner-role check. `includes/csrf.php` exposes CSRF-related functions. Database operations use PDO; checkout runs order creation, stock updates, item insertion, and cart clearing within a transaction.

The configured checkout choices are cash on delivery, card, and bank transfer. The selected choice is saved on the order; there is no payment-provider authorization or settlement in this application.

## 5.4 Database Implementation

`database/schema.sql` creates the `clothing_store` database and its principal tables. Tables use InnoDB, `utf8mb4`, primary and foreign keys, unique constraints, and indexes where defined. The PHP connection requests `utf8mb4`, exception-mode PDO errors, associative fetches, and native prepares. Local database credentials are hard-coded development defaults and should be replaced with deployment-specific secrets and a restricted database account.

## 5.5 Key Modules

- **Storefront and catalog:** `index.php`, `shop.php`, `product.php`, and informational pages.
- **Cart and checkout:** `cart.php`, `checkout.php`, and shared cart functions.
- **Customer accounts:** registration, login, account details, password recovery, order history, and wishlist pages.
- **Orders and reviews:** order creation, order detail/history, and customer review operations.
- **Administration:** dashboard, product management, order management, and account management under `admin/`.
- **Shared application services:** configuration, database bootstrap, authentication, CSRF functions, shared templates, and reusable functions under `config/` and `includes/`.
- **Static assets and uploads:** page-specific CSS and selected admin JavaScript under `assets/`; product images under `uploads/products/`.

# Chapter 6: Testing and Evaluation

## 6.1 Testing Methodology

The repository does not include an automated test suite. The following verification plan is intended for manual execution in a local environment after importing the schema and creating test accounts and products. For each case, record the PHP/MySQL versions, test data, actual result, and pass/fail outcome. Use a disposable database because checkout changes inventory and creates persistent orders.

Testing should cover the normal user journey, validation and authorization boundaries, database consistency, and presentation on a desktop and mobile-sized browser. Before a production release, add repeatable automated tests and run security and load testing on the actual deployment configuration.

## 6.2 Test Cases

**Table 6.1: Manual test cases and execution status**

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| TC-01 | Open the home page with seeded active products | Page loads and displays available featured items | Not executed in this report |
| TC-02 | Search for a known product and apply a category/sort option | Catalog reflects the requested query and only active products | Not executed in this report |
| TC-03 | Add a product to cart, change quantity, then remove it | Cart reflects each action and totals are recalculated | Not executed in this report |
| TC-04 | Attempt to add a wishlist item while signed out | User is directed to sign in and receives an appropriate message | Not executed in this report |
| TC-05 | Place an order with valid details and sufficient stock | Order and item rows are created, stock decreases, cart clears, confirmation opens | Not executed in this report |
| TC-06 | Submit checkout with missing required fields or invalid email | Order is not created and validation feedback is shown | Not executed in this report |
| TC-07 | Order more units than available stock | Transaction is rejected/rolled back; no partial order or stock change remains | Not executed in this report |
| TC-08 | Submit a request with an invalid/expired CSRF token | Protected operation is rejected with a security-related message | Not executed in this report |
| TC-09 | Sign in as assistant and try to manage assistant accounts | Owner-only action is denied and assistant is redirected | Not executed in this report |
| TC-10 | Upload an unsupported or larger-than-5-MB product image | Upload is rejected and an error is surfaced | Not executed in this report |
| TC-11 | Update an order to an allowed status as admin | Order status and update timestamp are saved | Not executed in this report |
| TC-12 | Sign in as a customer and view an order belonging to another customer | Access should be denied; verify this authorization boundary before release | Not executed in this report |

TC-12 is especially important: the repository should be reviewed and the behavior verified against ownership requirements, not inferred from the presence of login checks alone.

## 6.3 Test Results

No test execution evidence is included with this report. Therefore, no cases are marked passed or failed, and the application should not be treated as having passed the test plan. Populate the status column and record observed outcomes after running the tests against a configured local environment. Resolve failed security and data-integrity cases before deployment.

## 6.4 Performance Evaluation

No benchmark data or load-test results are provided. Performance depends on the PHP runtime, web server, database configuration, network, image sizes, indexes, and data volume. A suitable evaluation should measure representative page response times and database load under expected concurrency, then repeat after any indexing, caching, or image-optimization changes. Do not report a performance target as achieved until measured.

## 6.5 User Acceptance Testing

User acceptance testing has not been documented as completed. A proposed UAT session should involve a store owner/assistant and a customer representative. Ask participants to complete catalog discovery, cart changes, checkout, order-history review, product maintenance, and order-status updates. Record task completion, errors, participant feedback, device/browser, and any agreed acceptance criteria before declaring acceptance.

# Chapter 7: Conclusion and Future Work

## 7.1 Conclusion

Clothing Store brings together the core pages and data structures for a small clothing storefront: product discovery, cart management, customer accounts, wishlist, order capture, and basic store administration. Its PHP and MySQL foundation is accessible for local study and modification. The current implementation is a starting point rather than a fully integrated commerce service: payment choice is recorded but not processed, and production readiness, test coverage, and deployment operations remain the responsibility of the operator.

## 7.2 Limitations

- No payment gateway or online payment processing is integrated.
- The checkout code currently applies PKR 500 shipping to every non-empty order, while the configured announcement advertises free delivery above Rs. 3,000; these rules are inconsistent.
- No automated test suite, CI pipeline, benchmark results, or UAT evidence is provided.
- No production deployment, monitoring, backup, or restore service is included.
- Local-development database credentials and display-error settings require review before deployment.
- The presence of coupon schema does not establish a complete, verified coupon redemption feature.
- Current hosting capacity and supported PHP/database version ranges beyond the documented prerequisites are not specified.
- The source is mostly procedural and page-oriented, so larger feature growth may require stronger separation of responsibilities.

## 7.3 Future Work

1. Integrate a payment provider using its supported checkout and webhook flow; do not handle raw card data directly.
2. Align shipping fees and promotional announcements, and make delivery policy configurable and testable.
3. Add automated unit/integration tests for checkout, inventory, authentication, access control, and reset flows.
4. Review order ownership authorization, admin registration, password reset, session settings, CSRF coverage, image-upload handling, and output encoding before public deployment.
5. Move secrets and environment-specific settings out of source-controlled defaults; disable displayed PHP errors in production.
6. Add deployment documentation, migrations, backup/restore procedures, logs, and monitoring.
7. Complete and test coupon redemption and usage-limit behavior if coupons are required.
8. Improve accessibility, responsive UI verification, and usability testing with representative customers.
9. Measure performance under expected load and optimize images, queries, and indexes based on observed bottlenecks.

# References

1. Clothing Store project source code and setup documentation. [Repository](https://github.com/NosheenSajid/Boutique) and local [README](../README.md).
2. PHP Documentation. [https://www.php.net/docs.php](https://www.php.net/docs.php).
3. PHP Data Objects (PDO). [https://www.php.net/manual/en/book.pdo.php](https://www.php.net/manual/en/book.pdo.php).
4. MySQL Reference Manual. [https://dev.mysql.com/doc/](https://dev.mysql.com/doc/).
5. MariaDB Documentation. [https://mariadb.com/kb/en/documentation/](https://mariadb.com/kb/en/documentation/).
6. Apache HTTP Server Documentation. [https://httpd.apache.org/docs/](https://httpd.apache.org/docs/).
7. OWASP Cheat Sheet Series, for deployment security review. [https://cheatsheetseries.owasp.org/](https://cheatsheetseries.owasp.org/).

# Appendices

## Appendix A: User Manual

### A.1 Start the local application

1. Install XAMPP with Apache, MySQL/MariaDB, PHP, and PDO MySQL enabled.
2. Place the project under `C:\xampp\htdocs\clothing-store`.
3. Review `config/config.php` and set `BASE_URL` to the local project URL.
4. Review `config/database.php` and set database host, name, username, and password.
5. Start Apache and MySQL from the XAMPP Control Panel.
6. Import `database/schema.sql` into MySQL using phpMyAdmin or another MySQL client. The application creates the database if missing, but does not import its tables.
7. Open `http://localhost/clothing-store/` in a browser.
8. Register the initial owner at `http://localhost/clothing-store/admin/admin-register.php`, then sign in through `admin/admin-login.php`.

### A.2 Customer workflow

1. Open the storefront and use the catalog to search, filter, or sort products.
2. Open a product to review its details and availability.
3. Add products to the cart and adjust quantities on the cart page.
4. Sign in or register for account-specific features such as wishlist and order history. Checkout can also accept guest contact information.
5. Complete required contact and shipping fields, select one of the displayed payment methods, and submit the order.
6. Use the order details/history pages to review an order. The payment selection is recorded only; it is not processed online.

### A.3 Admin workflow

1. Sign in through the admin login page.
2. Use the dashboard to navigate to product, order, or account management.
3. Add or edit product details and inventory; upload supported JPG, PNG, WEBP, or GIF images no larger than 5 MB.
4. Review incoming orders and update status using the available status options.
5. Use owner-level account controls only when signed in as the store owner; assistant accounts do not have owner-only account-management privileges.

## Appendix B: Source Code Link

The project source repository is available at [https://github.com/NosheenSajid/Boutique](https://github.com/NosheenSajid/Boutique). The primary local setup instructions are in [README.md](../README.md).

## Appendix C: Plagiarism Report

No plagiarism/similarity report is generated or included in this repository. Attach the report produced by the institution-approved similarity-checking process here before academic submission. Do not represent this appendix as certified until that report has been obtained and reviewed.
