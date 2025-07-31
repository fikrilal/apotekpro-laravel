# J.620100.020.02 - Menggunakan Structured Query Language (SQL)

## 🎯 **Definisi Kompetensi**

Kompetensi ini mengukur kemampuan untuk mengimplementasikan SQL (Structured Query Language) yang efisien dan optimal dalam pengembangan aplikasi. Meliputi penguasaan DDL, DML, DCL, query optimization, indexing, stored procedures, dan database design yang mendukung performa aplikasi.

### **Kriteria Unjuk Kerja:**

-   ✅ Mengimplementasikan DDL (Data Definition Language) untuk structure management
-   ✅ Menguasai DML (Data Manipulation Language) untuk data operations
-   ✅ Menggunakan advanced SQL features seperti joins, subqueries, dan aggregations
-   ✅ Mengoptimalkan query performance dengan indexing dan query tuning
-   ✅ Mengimplementasikan stored procedures dan functions untuk business logic
-   ✅ Menerapkan database constraints dan transaction management

## 💾 **Implementasi SQL di ApotekPro**

### **1. Data Definition Language (DDL)**

#### **🏗️ Table Creation dengan Constraints**

**📂 Bukti Implementasi:**

-   **File**: `database/migrations/2024_01_15_create_drugs_table.php`

```sql
-- Generated SQL dari Laravel Migration
CREATE TABLE `drugs` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
    `harga` decimal(10,2) NOT NULL,
    `stok` int NOT NULL DEFAULT '0',
    `kategori_id` bigint unsigned NOT NULL,
    `TanggalKadaluarsa` date DEFAULT NULL,
    `deleted_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,

    PRIMARY KEY (`id`),

    -- FOREIGN KEY CONSTRAINT dengan CASCADE
    CONSTRAINT `drugs_kategori_id_foreign`
        FOREIGN KEY (`kategori_id`)
        REFERENCES `categories` (`id`)
        ON DELETE CASCADE,

    -- INDEXES untuk optimasi query
    KEY `drugs_nama_index` (`nama`),
    KEY `drugs_kategori_id_index` (`kategori_id`),
    KEY `drugs_tanggalkadaluarsa_index` (`TanggalKadaluarsa`),

    -- CHECK CONSTRAINTS untuk data integrity
    CONSTRAINT `drugs_harga_positive` CHECK (`harga` >= 0),
    CONSTRAINT `drugs_stok_positive` CHECK (`stok` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### **🔗 Complex Relationship Tables**

**📂 Bukti Implementasi:**

-   **File**: `database/migrations/2024_01_20_create_purchase_items_table.php`

```sql
-- Purchase Items table dengan composite relationships
CREATE TABLE `purchase_items` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `purchase_id` bigint unsigned NOT NULL,
    `drug_id` bigint unsigned NOT NULL,
    `quantity` int NOT NULL,
    `price` decimal(10,2) NOT NULL,
    `subtotal` decimal(10,2) NOT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,

    PRIMARY KEY (`id`),

    -- COMPOSITE FOREIGN KEYS
    CONSTRAINT `purchase_items_purchase_id_foreign`
        FOREIGN KEY (`purchase_id`)
        REFERENCES `purchases` (`id`)
        ON DELETE CASCADE,

    CONSTRAINT `purchase_items_drug_id_foreign`
        FOREIGN KEY (`drug_id`)
        REFERENCES `drugs` (`id`)
        ON DELETE CASCADE,

    -- COMPOSITE INDEX untuk query optimization
    KEY `purchase_items_purchase_drug_index` (`purchase_id`, `drug_id`),
    KEY `purchase_items_drug_id_index` (`drug_id`),

    -- BUSINESS CONSTRAINTS
    CONSTRAINT `purchase_items_quantity_positive` CHECK (`quantity` > 0),
    CONSTRAINT `purchase_items_price_positive` CHECK (`price` >= 0),
    CONSTRAINT `purchase_items_subtotal_positive` CHECK (`subtotal` >= 0),

    -- UNIQUE constraint untuk prevent duplicate items
    UNIQUE KEY `unique_purchase_drug` (`purchase_id`, `drug_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### **2. Data Manipulation Language (DML)**

#### **📊 Complex SELECT Operations**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/ReportController.php` (raw SQL queries)

```sql
-- SALES REPORT dengan multiple JOINs dan AGGREGATIONs
SELECT
    c.nama AS category_name,
    d.nama AS drug_name,
    SUM(pi.quantity) AS total_quantity_sold,
    SUM(pi.subtotal) AS total_revenue,
    AVG(pi.price) AS average_selling_price,
    COUNT(DISTINCT p.id) AS total_orders,
    MIN(p.created_at) AS first_sale_date,
    MAX(p.created_at) AS last_sale_date
FROM purchases p
INNER JOIN purchase_items pi ON p.id = pi.purchase_id
INNER JOIN drugs d ON pi.drug_id = d.id
INNER JOIN categories c ON d.kategori_id = c.id
WHERE p.status = 'completed'
    AND p.created_at BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY c.id, d.id
HAVING total_revenue > 100000 -- Filter high-revenue drugs only
ORDER BY total_revenue DESC, total_quantity_sold DESC
LIMIT 20;
```

#### **🔄 Advanced UPDATE Operations**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/StockManagementService.php`

```sql
-- BULK STOCK UPDATE menggunakan CASE WHEN
UPDATE drugs
SET
    stok = CASE
        WHEN id = 1 THEN 50
        WHEN id = 2 THEN 75
        WHEN id = 3 THEN 25
        ELSE stok
    END,
    updated_at = NOW()
WHERE id IN (1, 2, 3);

-- CONDITIONAL UPDATE berdasarkan business logic
UPDATE drugs
SET
    stok = GREATEST(0, stok - (
        SELECT COALESCE(SUM(pi.quantity), 0)
        FROM purchase_items pi
        INNER JOIN purchases p ON pi.purchase_id = p.id
        WHERE pi.drug_id = drugs.id
            AND p.status = 'pending'
            AND p.created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
    ))
WHERE stok > 0;
```

#### **➕ Complex INSERT Operations**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/PurchaseService.php`

```sql
-- BATCH INSERT dengan calculated values
INSERT INTO purchase_items (purchase_id, drug_id, quantity, price, subtotal, created_at, updated_at)
SELECT
    ? as purchase_id,
    d.id as drug_id,
    CASE
        WHEN d.id = 1 THEN 2
        WHEN d.id = 2 THEN 1
        WHEN d.id = 3 THEN 3
    END as quantity,
    d.harga as price,
    d.harga * CASE
        WHEN d.id = 1 THEN 2
        WHEN d.id = 2 THEN 1
        WHEN d.id = 3 THEN 3
    END as subtotal,
    NOW() as created_at,
    NOW() as updated_at
FROM drugs d
WHERE d.id IN (1, 2, 3)
    AND d.stok >= CASE
        WHEN d.id = 1 THEN 2
        WHEN d.id = 2 THEN 1
        WHEN d.id = 3 THEN 3
    END;
```

### **3. Advanced SQL Queries**

#### **🔍 Subqueries dan CTEs**

**📂 Bukti Implementasi:**

-   **File**: `app/Http/Controllers/AnalyticsController.php`

```sql
-- COMPLEX SUBQUERY untuk inventory analysis
SELECT
    d.nama,
    d.stok,
    d.harga,
    -- Subquery untuk sales velocity
    (
        SELECT COALESCE(SUM(pi.quantity), 0)
        FROM purchase_items pi
        INNER JOIN purchases p ON pi.purchase_id = p.id
        WHERE pi.drug_id = d.id
            AND p.status = 'completed'
            AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ) AS sales_last_30_days,

    -- Subquery untuk average sales per day
    (
        SELECT COALESCE(AVG(daily_sales.total), 0)
        FROM (
            SELECT DATE(p.created_at) as sale_date, SUM(pi.quantity) as total
            FROM purchase_items pi
            INNER JOIN purchases p ON pi.purchase_id = p.id
            WHERE pi.drug_id = d.id
                AND p.status = 'completed'
                AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(p.created_at)
        ) daily_sales
    ) AS avg_daily_sales,

    -- Calculated field untuk stock days remaining
    CASE
        WHEN (
            SELECT COALESCE(AVG(daily_sales.total), 0)
            FROM (
                SELECT DATE(p.created_at) as sale_date, SUM(pi.quantity) as total
                FROM purchase_items pi
                INNER JOIN purchases p ON pi.purchase_id = p.id
                WHERE pi.drug_id = d.id
                    AND p.status = 'completed'
                    AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(p.created_at)
            ) daily_sales
        ) > 0 THEN
            FLOOR(d.stok / (
                SELECT COALESCE(AVG(daily_sales.total), 0)
                FROM (
                    SELECT DATE(p.created_at) as sale_date, SUM(pi.quantity) as total
                    FROM purchase_items pi
                    INNER JOIN purchases p ON pi.purchase_id = p.id
                    WHERE pi.drug_id = d.id
                        AND p.status = 'completed'
                        AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    GROUP BY DATE(p.created_at)
                ) daily_sales
            ))
        ELSE 999
    END AS days_stock_remaining

FROM drugs d
WHERE d.deleted_at IS NULL
ORDER BY days_stock_remaining ASC;
```

#### **📈 Window Functions untuk Analytics**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/AnalyticsService.php`

```sql
-- WINDOW FUNCTIONS untuk sales trends
SELECT
    DATE(p.created_at) as sale_date,
    SUM(p.total_amount) as daily_revenue,

    -- Running total menggunakan window function
    SUM(SUM(p.total_amount)) OVER (
        ORDER BY DATE(p.created_at)
        ROWS UNBOUNDED PRECEDING
    ) as running_total,

    -- Moving average 7 hari
    AVG(SUM(p.total_amount)) OVER (
        ORDER BY DATE(p.created_at)
        ROWS 6 PRECEDING
    ) as moving_avg_7_days,

    -- Rank penjualan harian
    RANK() OVER (
        ORDER BY SUM(p.total_amount) DESC
    ) as revenue_rank,

    -- Percentage dari total monthly revenue
    (SUM(p.total_amount) * 100.0) / SUM(SUM(p.total_amount)) OVER (
        PARTITION BY YEAR(p.created_at), MONTH(p.created_at)
    ) as pct_of_monthly_revenue

FROM purchases p
WHERE p.status = 'completed'
    AND p.created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY)
GROUP BY DATE(p.created_at)
ORDER BY sale_date DESC;
```

### **4. Stored Procedures & Functions**

#### **⚙️ Business Logic Procedures**

**📂 Bukti Implementasi:**

-   **File**: `database/procedures/update_drug_stock.sql`

```sql
-- STORED PROCEDURE untuk stock management
DELIMITER //

CREATE PROCEDURE UpdateDrugStock(
    IN p_drug_id BIGINT,
    IN p_quantity_change INT,
    IN p_operation VARCHAR(10), -- 'increase' or 'decrease'
    OUT p_result VARCHAR(100)
)
BEGIN
    DECLARE current_stock INT DEFAULT 0;
    DECLARE new_stock INT DEFAULT 0;
    DECLARE stock_warning_level INT DEFAULT 10;

    -- ERROR HANDLING
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_result = 'ERROR: Stock update failed';
    END;

    START TRANSACTION;

    -- GET current stock dengan row locking
    SELECT stok INTO current_stock
    FROM drugs
    WHERE id = p_drug_id
    FOR UPDATE;

    -- CHECK if drug exists
    IF current_stock IS NULL THEN
        SET p_result = 'ERROR: Drug not found';
        ROLLBACK;
    ELSE
        -- CALCULATE new stock
        IF p_operation = 'increase' THEN
            SET new_stock = current_stock + p_quantity_change;
        ELSEIF p_operation = 'decrease' THEN
            IF current_stock >= p_quantity_change THEN
                SET new_stock = current_stock - p_quantity_change;
            ELSE
                SET p_result = 'ERROR: Insufficient stock';
                ROLLBACK;
                LEAVE;
            END IF;
        ELSE
            SET p_result = 'ERROR: Invalid operation';
            ROLLBACK;
            LEAVE;
        END IF;

        -- UPDATE stock
        UPDATE drugs
        SET stok = new_stock, updated_at = NOW()
        WHERE id = p_drug_id;

        -- LOG stock change
        INSERT INTO stock_logs (drug_id, old_stock, new_stock, change_amount, operation_type, created_at)
        VALUES (p_drug_id, current_stock, new_stock, p_quantity_change, p_operation, NOW());

        -- CHECK for low stock warning
        IF new_stock <= stock_warning_level THEN
            SET p_result = CONCAT('SUCCESS: Stock updated. WARNING: Low stock (', new_stock, ')');
        ELSE
            SET p_result = CONCAT('SUCCESS: Stock updated to ', new_stock);
        END IF;

        COMMIT;
    END IF;
END//

DELIMITER ;
```

#### **📊 Analytical Functions**

**📂 Bukti Implementasi:**

-   **File**: `database/functions/calculate_profit_margin.sql`

```sql
-- FUNCTION untuk calculate profit margin
DELIMITER //

CREATE FUNCTION CalculateProfitMargin(
    p_drug_id BIGINT,
    p_period_days INT
) RETURNS DECIMAL(5,2)
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE total_revenue DECIMAL(12,2) DEFAULT 0;
    DECLARE total_cost DECIMAL(12,2) DEFAULT 0;
    DECLARE profit_margin DECIMAL(5,2) DEFAULT 0;

    -- GET total revenue untuk period
    SELECT COALESCE(SUM(pi.subtotal), 0) INTO total_revenue
    FROM purchase_items pi
    INNER JOIN purchases p ON pi.purchase_id = p.id
    WHERE pi.drug_id = p_drug_id
        AND p.status = 'completed'
        AND p.created_at >= DATE_SUB(NOW(), INTERVAL p_period_days DAY);

    -- GET total cost (assuming cost price is 70% of selling price)
    SELECT COALESCE(SUM(pi.quantity * (d.harga * 0.7)), 0) INTO total_cost
    FROM purchase_items pi
    INNER JOIN purchases p ON pi.purchase_id = p.id
    INNER JOIN drugs d ON pi.drug_id = d.id
    WHERE pi.drug_id = p_drug_id
        AND p.status = 'completed'
        AND p.created_at >= DATE_SUB(NOW(), INTERVAL p_period_days DAY);

    -- CALCULATE profit margin
    IF total_revenue > 0 THEN
        SET profit_margin = ((total_revenue - total_cost) / total_revenue) * 100;
    END IF;

    RETURN profit_margin;
END//

DELIMITER ;
```

### **5. Query Optimization & Indexing**

#### **📚 Index Strategy Implementation**

**📂 Bukti Implementasi:**

-   **File**: `database/migrations/2024_02_01_add_performance_indexes.php`

```sql
-- COMPOSITE INDEXES untuk complex queries
ALTER TABLE `drugs`
ADD INDEX `idx_category_stock_expiry` (`kategori_id`, `stok`, `TanggalKadaluarsa`);

-- PARTIAL INDEX untuk frequently filtered data
ALTER TABLE `purchases`
ADD INDEX `idx_status_date` (`status`, `created_at`)
WHERE `status` IN ('completed', 'pending');

-- FULL TEXT INDEX untuk search functionality
ALTER TABLE `drugs`
ADD FULLTEXT INDEX `idx_fulltext_search` (`nama`, `deskripsi`);

-- COVERING INDEX untuk report queries
ALTER TABLE `purchase_items`
ADD INDEX `idx_covering_reports` (`drug_id`, `purchase_id`, `quantity`, `subtotal`);
```

#### **⚡ Query Performance Analysis**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/QueryOptimizationService.php`

```sql
-- EXPLAIN query untuk performance analysis
EXPLAIN FORMAT=JSON
SELECT
    d.nama,
    SUM(pi.quantity) as total_sold,
    SUM(pi.subtotal) as revenue
FROM drugs d
INNER JOIN purchase_items pi ON d.id = pi.drug_id
INNER JOIN purchases p ON pi.purchase_id = p.id
WHERE p.status = 'completed'
    AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    AND d.kategori_id = 1
GROUP BY d.id
ORDER BY revenue DESC;

-- OPTIMIZED VERSION dengan proper indexing
SELECT /*+ USE_INDEX(d, idx_category_stock_expiry) */
    d.nama,
    SUM(pi.quantity) as total_sold,
    SUM(pi.subtotal) as revenue
FROM drugs d
INNER JOIN purchase_items pi ON d.id = pi.drug_id
INNER JOIN purchases p ON pi.purchase_id = p.id
WHERE p.status = 'completed'
    AND p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    AND d.kategori_id = 1
GROUP BY d.id, d.nama  -- Add nama to GROUP BY untuk optimization
ORDER BY revenue DESC;
```

### **6. Database Transactions & Concurrency**

#### **🔒 Transaction Isolation Levels**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/TransactionService.php`

```sql
-- READ COMMITTED untuk standard operations
SET TRANSACTION ISOLATION LEVEL READ COMMITTED;

BEGIN;
    -- UPDATE stock dengan proper locking
    UPDATE drugs
    SET stok = stok - 5
    WHERE id = 1 AND stok >= 5;

    -- CHECK affected rows
    IF ROW_COUNT() = 0 THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient stock';
    END IF;

    -- INSERT purchase record
    INSERT INTO purchases (user_id, total_amount, status, created_at)
    VALUES (1, 50000, 'completed', NOW());

COMMIT;

-- SERIALIZABLE untuk critical operations
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

BEGIN;
    -- LOCK tables untuk consistency
    LOCK TABLES drugs WRITE, purchase_items WRITE;

    -- Complex multi-table transaction
    -- ... business logic

    UNLOCK TABLES;
COMMIT;
```

#### **⚖️ Deadlock Prevention**

**📂 Bukti Implementasi:**

-   **File**: `app/Services/ConcurrencyService.php`

```sql
-- CONSISTENT lock ordering untuk deadlock prevention
BEGIN;
    -- Always lock tables in same order: drugs -> purchases -> purchase_items
    SELECT * FROM drugs WHERE id IN (1, 2, 3) ORDER BY id FOR UPDATE;
    SELECT * FROM purchases WHERE id = 1 FOR UPDATE;

    -- Perform updates
    UPDATE drugs SET stok = stok - 1 WHERE id = 1;
    UPDATE purchases SET total_amount = total_amount + 10000 WHERE id = 1;

COMMIT;

-- RETRY logic untuk handling deadlocks
DECLARE retry_count INT DEFAULT 0;
DECLARE max_retries INT DEFAULT 3;

retry_loop: LOOP
    SET retry_count = retry_count + 1;

    BEGIN
        DECLARE CONTINUE HANDLER FOR SQLSTATE '40001' -- Deadlock detected
        BEGIN
            IF retry_count >= max_retries THEN
                LEAVE retry_loop;
            END IF;
            -- Random delay untuk reduce collision
            SELECT SLEEP(RAND() * 0.1);
        END;

        -- Transaction logic here
        START TRANSACTION;
        -- ... business operations
        COMMIT;

        LEAVE retry_loop; -- Success, exit loop
    END;
END LOOP;
```

## 🛠️ **Latihan Praktis**

### **1. Complex Query Development**

Implementasikan advanced analytics queries:

```sql
-- Customer lifetime value calculation
-- Product recommendation based on purchase history
-- Seasonal sales trend analysis
-- Inventory turnover optimization
```

### **2. Performance Optimization**

Optimasi query untuk production workload:

```sql
-- Identify slow queries using EXPLAIN
-- Design optimal indexing strategy
-- Implement query caching
-- Optimize JOIN operations
```

### **3. Stored Procedure Development**

Buat business logic procedures:

```sql
-- Monthly inventory reorder procedure
-- Customer loyalty points calculation
-- Automated stock alert system
-- Sales commission calculation
```

---

**💡 Kesimpulan:** Implementasi SQL di ApotekPro mendemonstrasikan penggunaan advanced SQL features secara optimal, mulai dari basic CRUD operations hingga complex analytical queries, stored procedures, dan performance optimization yang mendukung scalability aplikasi.

**🎯 Poin Pembelajaran Utama:**

-   **DDL/DML Mastery** memungkinkan database structure dan data management yang efisien
-   **Advanced Queries** dengan subqueries dan window functions untuk complex analytics
-   **Stored Procedures** mengencapsulate business logic di database level
-   **Query Optimization** melalui proper indexing dan execution plan analysis
-   **Transaction Management** memastikan data consistency dan concurrency handling
