# Inventory Management Module - Yarn Management Sub-module

## Overview
The Yarn Management module consists of two main components: Yarn Receive (`yarn_receive.php`) and Yarn Issue (`yarn_issue.php`). This system manages the complete yarn inventory lifecycle from procurement to consumption, including lot management, FIFO/LIFO inventory control, storage location tracking, and comprehensive yarn specifications.

## Yarn Receive Form Structure

### Master Form: `yarn_receive_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from yarn_receive.php line 328
var dataString = "txt_mrr_no*cbo_company_name*cbo_receive_basis*cbo_receive_purpose*txt_receive_date*txt_challan_no*cbo_store_name*txt_lc_no*hidden_lc_id*cbo_supplier*cbo_currency*txt_exchange_rate*cbo_source*txt_wo_pi*txt_wo_pi_id*cbo_yarn_count*cbocomposition1*cbocomposition2*percentage1*percentage2*cbo_yarn_type*btn_color*cbo_color*txt_yarn_lot*txt_brand*txt_receive_qty*txt_rate*txt_avg_rate*txt_dyeing_charge*txt_ile*cbo_uom*txt_amount*txt_book_currency*txt_order_qty*txt_no_bag*txt_prod_code*txt_room*txt_rack*txt_self*txt_binbox*txt_prod_id*update_id*txt_cone_per_bag*txt_remarks*txt_weight_per_bag*txt_weight_per_cone*job_no*txt_issue_challan_no*txt_issue_id*allocation_maintained*cbo_party";
```

#### Complete Yarn Receive Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **MRR Number** | `txt_mrr_no` | text_boxes | **Yes** | - | readonly | Material Receive Record number |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads supplier/store | Company selection |
| **Receive Basis** | `cbo_receive_basis` | dropdown | **Yes** | - | onChange="fn_independent()" | Receive basis (WO/PI/Independent) |
| **Receive Purpose** | `cbo_receive_purpose` | dropdown | **Yes** | - | onChange="load_supplier()" | Purpose (Knitting/Dyeing/etc.) |
| **Receive Date** | `txt_receive_date` | datepicker | **Yes** | - | onChange="exchange_rate()" | Receive date |
| **Challan No** | `txt_challan_no` | text_boxes | **Yes** | - | - | Supplier challan number |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | - | - | Store selection |
| **WO/PI** | `txt_wo_pi` | text_boxes | Conditional | - | readonly, onDblClick popup | Work order/PI reference |
| **WO/PI ID** | `txt_wo_pi_id` | text_boxes | Conditional | - | hidden | Work order/PI ID |
| **Supplier** | `cbo_supplier` | dropdown | **Yes** | - | - | Supplier selection |
| **Loan Party** | `cbo_party` | dropdown | Conditional | - | - | Loan party (for loan purpose) |
| **Currency** | `cbo_currency` | dropdown | **Yes** | - | onChange="exchange_rate()" | Currency selection |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | **Yes** | - | onBlur="fn_calile()" | Exchange rate |
| **Source** | `cbo_source` | dropdown | **Yes** | - | - | Source (Local/Import) |
| **L/C No** | `txt_lc_no` | text_boxes | Conditional | - | readonly, onDblClick popup | Letter of credit |
| **L/C ID** | `hidden_lc_id` | text_boxes | Conditional | - | hidden | L/C ID reference |
| **Issue Challan No** | `txt_issue_challan_no` | text_boxes | Conditional | - | readonly, onDblClick popup | Issue challan reference |
| **Issue ID** | `txt_issue_id` | text_boxes | Conditional | - | hidden | Issue ID reference |

#### Yarn Specification Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Yarn Count** | `cbo_yarn_count` | dropdown | **Yes** | Yarn count selection |
| **Composition 1** | `cbocomposition1` | dropdown | **Yes** | Primary composition |
| **Percentage 1** | `percentage1` | text_boxes_numeric | **Yes** | Primary composition percentage |
| **Composition 2** | `cbocomposition2` | dropdown | No | Secondary composition |
| **Percentage 2** | `percentage2` | text_boxes_numeric | No | Secondary composition percentage |
| **Yarn Type** | `cbo_yarn_type` | dropdown | **Yes** | Yarn type (Carded/Combed/etc.) |
| **Color** | `cbo_color` | dropdown | **Yes** | Color selection |
| **Color Button** | `btn_color` | button | No | New color creation |
| **Yarn Lot/Batch** | `txt_yarn_lot` | text_boxes | **Yes** | Lot/batch number |
| **Brand** | `txt_brand` | text_boxes | No | Brand name |

#### Quantity and Rate Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Receive Quantity** | `txt_receive_qty` | text_boxes_numeric | **Yes** | Received quantity |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Rate** | `txt_rate` | text_boxes_numeric | **Yes** | Unit rate |
| **Average Rate** | `txt_avg_rate` | text_boxes_numeric | No | Average rate (calculated) |
| **Dyeing Charge** | `txt_dyeing_charge` | text_boxes_numeric | No | Dyeing charge |
| **ILE%** | `txt_ile` | text_boxes_numeric | No | Import License Entitlement |
| **Amount** | `txt_amount` | text_boxes_numeric | No | Total amount (calculated) |
| **Book Currency** | `txt_book_currency` | text_boxes_numeric | No | Amount in book currency |

#### Physical Specification Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **No. of Bags** | `txt_no_bag` | text_boxes_numeric | Number of bags |
| **No. of Cone** | `txt_cone_per_bag` | text_boxes_numeric | Cones per bag |
| **Weight per Bag** | `txt_weight_per_bag` | text_boxes_numeric | Weight per bag (KG) |
| **Weight per Cone** | `txt_weight_per_cone` | text_boxes_numeric | Weight per cone (KG) |

#### Storage Location Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Room** | `txt_room` | text_boxes_numeric | Room number |
| **Rack** | `txt_rack` | text_boxes_numeric | Rack number |
| **Shelf** | `txt_self` | text_boxes_numeric | Shelf number |
| **Bin/Box** | `txt_binbox` | text_boxes_numeric | Bin/box number |

#### System Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Product Code** | `txt_prod_code` | text_boxes | Auto-generated product code |
| **Product ID** | `txt_prod_id` | text_boxes | Product master ID |
| **Update ID** | `update_id` | text_boxes | Update reference ID |
| **Job No** | `job_no` | text_boxes | Job number (for booking basis) |
| **Remarks** | `txt_remarks` | text_boxes | General remarks |
| **Allocation Maintained** | `allocation_maintained` | text_boxes | Allocation flag |

## Yarn Issue Form Structure

### Master Form: `yarn_issue_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for yarn issue
var required_fields = "cbo_company_name*cbo_issue_basis*cbo_issue_purpose*txt_issue_date*cbo_store_name*txt_lot_no*txt_issue_qnty";
```

#### Complete Yarn Issue Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Issue Number** | `txt_issue_no` | text_boxes | **Yes** | Auto-generated issue number |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | Company selection |
| **Issue Basis** | `cbo_issue_basis` | dropdown | **Yes** | Issue basis (Booking/Independent) |
| **Issue Purpose** | `cbo_issue_purpose` | dropdown | **Yes** | Purpose (Knitting/Dyeing/Sales/etc.) |
| **Issue Date** | `txt_issue_date` | datepicker | **Yes** | Issue date |
| **Booking Number** | `txt_booking_no` | text_boxes | Conditional | Booking reference |
| **Booking ID** | `txt_booking_id` | text_boxes | Conditional | Hidden booking ID |
| **Location** | `cbo_location` | dropdown | No | Location selection |
| **Knitting Source** | `cbo_knitting_source` | dropdown | Conditional | Knitting source |
| **Issue To** | `cbo_knitting_company` | dropdown | Conditional | Issue to company |
| **Supplier** | `cbo_supplier` | dropdown | **Yes** | Supplier selection |
| **Challan/Program No** | `txt_challan_no` | text_boxes | No | Challan/program number |
| **Loan Party** | `cbo_loan_party` | dropdown | Conditional | Loan party |
| **Sample Type** | `cbo_sample_type` | dropdown | Conditional | Sample type |
| **Buyer Name** | `cbo_buyer_name` | dropdown | Conditional | Buyer selection |
| **Style Reference** | `txt_style_ref` | text_boxes | No | Style reference (readonly) |
| **Buyer Job No** | `txt_buyer_job_no` | text_boxes | No | Buyer job number (readonly) |
| **Remarks** | `txt_remarks` | text_boxes | No | General remarks |
| **Ready to Approve** | `cbo_ready_to_approved` | dropdown | No | Approval readiness |

#### Issue Item Details Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Requisition No** | `txt_req_no` | text_boxes | No | Requisition reference |
| **Lot No** | `txt_lot_no` | text_boxes | **Yes** | Yarn lot selection (popup) |
| **Product ID** | `txt_prod_id` | text_boxes | **Yes** | Hidden product ID |
| **Issue Quantity** | `txt_issue_qnty` | text_boxes_numeric | **Yes** | Issue quantity |
| **Current Stock** | `txt_current_stock` | text_boxes_numeric | No | Current stock (readonly) |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | Store selection |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Composition** | `txt_composition` | text_boxes | No | Composition (readonly) |
| **Yarn Type** | `cbo_yarn_type` | dropdown | No | Yarn type (readonly) |
| **Color** | `cbo_color` | dropdown | No | Color (readonly) |
| **Brand** | `cbo_brand` | dropdown | No | Brand (readonly) |

#### Physical Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **No. of Cone** | `txt_no_cone` | text_boxes_numeric | Number of cones |
| **Weight per Bag** | `txt_weight_per_bag` | text_boxes_numeric | Weight per bag |
| **Weight per Cone** | `txt_weight_per_cone` | text_boxes_numeric | Weight per cone |

#### Storage Location Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Room** | `cbo_room` | dropdown | Room selection |
| **Rack** | `cbo_rack` | dropdown | Rack selection |
| **Shelf** | `cbo_self` | dropdown | Shelf selection |
| **Bin/Box** | `cbo_bin_box` | dropdown | Bin/box selection |

## Database Schema

### Primary Table: `inv_receive_master` (Yarn Receive Master)

```sql
CREATE TABLE inv_receive_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recv_number_prefix VARCHAR(100),
    recv_number_prefix_num INT,
    recv_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL DEFAULT 1, -- 1 for Yarn Receive
    item_category INT NOT NULL DEFAULT 1, -- 1 for Yarn
    company_id INT NOT NULL,
    receive_basis INT NOT NULL,
    receive_purpose INT NOT NULL,
    receive_date DATE NOT NULL,
    booking_id INT,
    challan_no VARCHAR(100) NOT NULL,
    store_id INT NOT NULL,
    exchange_rate DECIMAL(12,4) NOT NULL,
    currency_id INT NOT NULL,
    supplier_id INT NOT NULL,
    loan_party INT,
    yarn_issue_challan_no VARCHAR(100),
    issue_id INT,
    lc_no VARCHAR(100),
    lc_id INT,
    source INT NOT NULL,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (supplier_id) REFERENCES lib_supplier(id),
    FOREIGN KEY (store_id) REFERENCES lib_store_location(id),
    FOREIGN KEY (currency_id) REFERENCES lib_currency(id),
    INDEX idx_recv_number (recv_number),
    INDEX idx_company_date (company_id, receive_date),
    INDEX idx_supplier (supplier_id)
);
```

### Secondary Table: `inv_transaction` (Inventory Transactions)

```sql
CREATE TABLE inv_transaction (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    receive_basis INT,
    pi_wo_batch_no INT,
    company_id INT NOT NULL,
    supplier_id INT,
    prod_id INT NOT NULL,
    product_code VARCHAR(100),
    item_category INT NOT NULL,
    transaction_type INT NOT NULL, -- 1=Receive, 2=Issue, 3=Receive Return, 4=Issue Return
    transaction_date DATE NOT NULL,
    store_id INT NOT NULL,
    brand_id INT,
    order_uom INT,
    order_qnty DECIMAL(12,4),
    order_rate DECIMAL(12,4),
    order_ile DECIMAL(5,2),
    order_ile_cost DECIMAL(12,2),
    order_amount DECIMAL(12,2),
    cons_uom INT,
    cons_quantity DECIMAL(12,4),
    cons_rate DECIMAL(12,4),
    cons_avg_rate DECIMAL(12,4),
    dye_charge DECIMAL(12,4),
    cons_ile DECIMAL(5,2),
    cons_ile_cost DECIMAL(12,2),
    cons_amount DECIMAL(12,2),
    balance_qnty DECIMAL(12,4),
    balance_amount DECIMAL(12,2),
    no_of_bags INT,
    cone_per_bag INT,
    weight_per_bag DECIMAL(10,3),
    weight_per_cone DECIMAL(10,3),
    room VARCHAR(50),
    rack VARCHAR(50),
    self VARCHAR(50),
    bin_box VARCHAR(50),
    remarks VARCHAR(500),
    job_no VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (mst_id) REFERENCES inv_receive_master(id),
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (prod_id) REFERENCES product_details_master(id),
    FOREIGN KEY (store_id) REFERENCES lib_store_location(id),
    INDEX idx_prod_store (prod_id, store_id),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_transaction_type (transaction_type),
    INDEX idx_job_no (job_no)
);
```

### Product Master Table: `product_details_master`

```sql
CREATE TABLE product_details_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_id INT NOT NULL,
    supplier_id INT,
    item_category_id INT NOT NULL,
    product_name_details VARCHAR(500) NOT NULL,
    lot VARCHAR(100) NOT NULL,
    item_code VARCHAR(100),
    item_description VARCHAR(500),
    item_size VARCHAR(100),
    item_group_id INT,
    unit_of_measure INT,
    yarn_count_id INT,
    yarn_comp_type1st INT,
    yarn_comp_percent1st DECIMAL(5,2),
    yarn_comp_type2nd INT,
    yarn_comp_percent2nd DECIMAL(5,2),
    yarn_type INT,
    color INT,
    brand VARCHAR(100),
    current_stock DECIMAL(12,4) DEFAULT 0,
    avg_rate_per_unit DECIMAL(12,4) DEFAULT 0,
    stock_value DECIMAL(12,2) DEFAULT 0,
    allocated_qnty DECIMAL(12,4) DEFAULT 0,
    available_qnty DECIMAL(12,4) DEFAULT 0,
    re_order_label DECIMAL(12,4),
    minimum_label DECIMAL(12,4),
    maximum_label DECIMAL(12,4),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (supplier_id) REFERENCES lib_supplier(id),
    FOREIGN KEY (yarn_count_id) REFERENCES lib_yarn_count(id),
    FOREIGN KEY (color) REFERENCES lib_color(id),
    UNIQUE KEY unique_product (company_id, supplier_id, lot, yarn_count_id, yarn_comp_type1st, yarn_comp_percent1st, yarn_type, color),
    INDEX idx_lot (lot),
    INDEX idx_item_category (item_category_id),
    INDEX idx_current_stock (current_stock)
);
```

### Issue Master Table: `inv_issue_master`

```sql
CREATE TABLE inv_issue_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    issue_number_prefix VARCHAR(100),
    issue_number_prefix_num INT,
    issue_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL DEFAULT 3, -- 3 for Yarn Issue
    item_category INT NOT NULL DEFAULT 1, -- 1 for Yarn
    company_id INT NOT NULL,
    issue_basis INT NOT NULL,
    issue_purpose INT NOT NULL,
    issue_date DATE NOT NULL,
    booking_id INT,
    booking_no VARCHAR(100),
    challan_no VARCHAR(100),
    store_id INT NOT NULL,
    knit_dye_source INT,
    knit_dye_company INT,
    location_id INT,
    supplier_id INT,
    loan_party INT,
    sample_type INT,
    buyer_id INT,
    style_ref VARCHAR(100),
    buyer_job_no VARCHAR(100),
    remarks VARCHAR(500),
    ready_to_approved INT DEFAULT 2,
    is_approved INT DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (store_id) REFERENCES lib_store_location(id),
    FOREIGN KEY (supplier_id) REFERENCES lib_supplier(id),
    FOREIGN KEY (buyer_id) REFERENCES lib_buyer(id),
    INDEX idx_issue_number (issue_number),
    INDEX idx_company_date (company_id, issue_date),
    INDEX idx_booking_no (booking_no)
);
```

## Business Logic Examples

### 1. Yarn Receive Form Validation
```javascript
function fnc_yarn_receive_entry(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    // Check allocation maintenance
    var allocation_maintained = $('#allocation_maintained').val();
    if(allocation_maintained == 1) {
        if(form_validation('cbo_company_name*cbo_receive_basis*cbo_receive_purpose*txt_receive_date*txt_challan_no*cbo_store_name*cbo_supplier*cbo_yarn_count*cbocomposition1*percentage1*cbo_yarn_type*cbo_color*txt_yarn_lot*txt_receive_qty*txt_rate','Company*Receive Basis*Receive Purpose*Receive Date*Challan No*Store Name*Supplier*Yarn Count*Composition*Percentage*Yarn Type*Color*Yarn Lot*Receive Qty*Rate')==false) {
            return;
        }
    }
    
    // Percentage validation
    var percentage1 = $('#percentage1').val()*1;
    var percentage2 = $('#percentage2').val()*1;
    var total_percentage = percentage1 + percentage2;
    
    if(total_percentage != 100) {
        alert("Total percentage must be 100%");
        return;
    }
    
    // Rate validation
    if($('#txt_rate').val()*1 <= 0) {
        alert("Rate must be greater than zero");
        return;
    }
    
    // Quantity validation
    if($('#txt_receive_qty').val()*1 <= 0) {
        alert("Receive quantity must be greater than zero");
        return;
    }
}
```

### 2. Product Code Generation
```javascript
function generate_product_code() {
    var yarn_count = $('#cbo_yarn_count').val();
    var composition1 = $('#cbocomposition1').val();
    var percentage1 = $('#percentage1').val();
    var yarn_type = $('#cbo_yarn_type').val();
    var color = $('#cbo_color').val();
    
    if(yarn_count != 0 && composition1 != 0 && yarn_type != 0 && color != 0) {
        var product_code = yarn_count + "-" + composition1 + "-" + percentage1 + "-" + yarn_type + "-" + color;
        $('#txt_prod_code').val(product_code);
        
        // Check if product exists
        var response = return_global_ajax_value(product_code, 'check_product_code', '', 'requires/yarn_receive_controller');
        if(response != "") {
            $('#txt_prod_id').val(response);
        }
    }
}
```

### 3. ILE Calculation
```javascript
function fn_calile() {
    var company_id = $('#cbo_company_name').val();
    var source = $('#cbo_source').val();
    var rate = $('#txt_rate').val()*1;
    var exchange_rate = $('#txt_exchange_rate').val()*1;
    var receive_qty = $('#txt_receive_qty').val()*1;
    
    if(company_id != 0 && source != 0) {
        var ile_response = return_global_ajax_value(company_id+"**"+source, 'get_ile_load', '', 'requires/yarn_receive_controller');
        var ile_percent = ile_response*1;
        
        var ile_cost = (ile_percent/100) * (rate * exchange_rate);
        $('#txt_ile').val(ile_cost.toFixed(4));
        
        // Calculate total amount
        var total_amount = (rate * receive_qty) + (ile_cost * receive_qty);
        $('#txt_amount').val(total_amount.toFixed(2));
        
        // Book currency calculation
        var book_currency = total_amount * exchange_rate;
        $('#txt_book_currency').val(book_currency.toFixed(2));
    }
}
```

### 4. Stock Validation for Issue
```javascript
function validate_stock_quantity() {
    var issue_qty = $('#txt_issue_qnty').val()*1;
    var current_stock = $('#txt_current_stock').val()*1;
    var allocated_qty = $('#hidden_allocated_qty').val()*1;
    var available_qty = current_stock - allocated_qty;
    
    if(issue_qty > available_qty) {
        alert("Issue quantity cannot exceed available quantity. Available: " + available_qty);
        $('#txt_issue_qnty').val('');
        return false;
    }
    
    return true;
}
```

### 5. FIFO/LIFO Logic
```javascript
function apply_fifo_logic(prod_id, store_id, issue_qty) {
    var fifo_data = return_global_ajax_value(prod_id+"**"+store_id+"**"+issue_qty, 'get_fifo_data', '', 'requires/yarn_issue_controller');
    var fifo_array = fifo_data.split("##");
    
    var total_issued = 0;
    var issue_details = [];
    
    for(var i = 0; i < fifo_array.length; i++) {
        if(fifo_array[i] != "") {
            var lot_data = fifo_array[i].split("**");
            var lot_id = lot_data[0];
            var lot_qty = lot_data[1]*1;
            var lot_rate = lot_data[2]*1;
            
            var issue_from_lot = Math.min(lot_qty, issue_qty - total_issued);
            
            issue_details.push({
                lot_id: lot_id,
                issue_qty: issue_from_lot,
                rate: lot_rate
            });
            
            total_issued += issue_from_lot;
            
            if(total_issued >= issue_qty) break;
        }
    }
    
    return issue_details;
}
```

## Dropdown Options

### Receive Basis Options
```php
$receive_basis_arr = array(1=>"Work Order",2=>"PI",4=>"Independent");
```

### Receive Purpose Options
```php
$yarn_issue_purpose = array(2=>"Yarn Dyeing",5=>"Loan",6=>"Sample-material",15=>"Fabric Dyeing",16=>"Knitting");
```

### Issue Basis Options
```php
$issue_basis = array(1=>"Booking",2=>"Independent");
```

### Issue Purpose Options
```php
$yarn_issue_purpose = array(1=>"Knitting",2=>"Yarn Dyeing",3=>"Sales",4=>"Sample",5=>"Loan",6=>"Sample-material",7=>"Yarn Test",8=>"Sample-No Order");
```

### Yarn Count Options
```php
// From lib_yarn_count table
$yarn_count = array(1=>"10s",2=>"20s",3=>"30s",4=>"40s",5=>"50s",6=>"60s");
```

### Composition Options
```php
$composition = array(1=>"Cotton",2=>"Polyester",3=>"Viscose",4=>"Lycra",5=>"Modal",6=>"Acrylic");
```

### Yarn Type Options
```php
$yarn_type = array(1=>"Carded",2=>"Combed",3=>"Open End",4=>"Ring Spun",5=>"Compact");
```

### Source Options
```php
$source = array(1=>"Abroad",2=>"EPZ",3=>"Non-EPZ");
```

### Currency Options
```php
$currency = array(1=>"Taka",2=>"USD",3=>"EURO",4=>"CHF",5=>"SGD",6=>"Pound",7=>"YEN");
```

## Sample Data Example

### Typical Yarn Receive Entry
```
MRR Number: YRN-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Receive Basis: Work Order
Receive Purpose: Knitting
Receive Date: 2024-01-20
Challan No: SUP-CH-001
Store Name: Main Yarn Store
Supplier: XYZ Spinning Mills
Currency: USD
Exchange Rate: 84.50
Source: Non-EPZ

Yarn Specifications:
Yarn Count: 30s
Composition 1: Cotton (100%)
Yarn Type: Combed
Color: Raw White
Yarn Lot: LOT-2024-001
Brand: Premium Cotton

Quantity & Rate:
Receive Quantity: 1000 KG
UOM: KG
Rate: $3.25/KG
Dyeing Charge: $0.15/KG
ILE%: 2.5%
Amount: $3,481.25
Book Currency: ৳294,265.63

Physical Details:
No. of Bags: 20
No. of Cone: 50 cones/bag
Weight per Bag: 50 KG
Weight per Cone: 1 KG

Storage Location:
Room: 101
Rack: A-01
Shelf: 01
Bin/Box: 001
```

### Typical Yarn Issue Entry
```
Issue Number: YIS-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Issue Basis: Booking
Issue Purpose: Knitting
Issue Date: 2024-01-25
Booking Number: FB-24-001
Knitting Source: In-house
Issue To: Knitting Floor-1
Store Name: Main Yarn Store

Issue Details:
Lot No: LOT-2024-001
Issue Quantity: 500 KG
Current Stock: 1000 KG
UOM: KG
Composition: Cotton 100%
Yarn Type: Combed
Color: Raw White
Brand: Premium Cotton

Physical Details:
No. of Cone: 500
Weight per Cone: 1 KG

Storage Location:
Room: 101
Rack: A-01
Shelf: 01
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/YarnReceive.php
class YarnReceive extends Model
{
    protected $table = 'inv_receive_master';

    protected $fillable = [
        'recv_number', 'company_id', 'receive_basis', 'receive_purpose',
        'receive_date', 'booking_id', 'challan_no', 'store_id',
        'exchange_rate', 'currency_id', 'supplier_id', 'loan_party',
        'yarn_issue_challan_no', 'issue_id', 'lc_id', 'source'
    ];

    protected $casts = [
        'receive_date' => 'date',
        'exchange_rate' => 'decimal:4',
    ];

    // Scope for yarn receives
    public function scopeYarn($query) {
        return $query->where('item_category', 1)->where('entry_form', 1);
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function transactions() {
        return $this->hasMany(InventoryTransaction::class, 'mst_id');
    }

    // Auto-generate MRR number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->recv_number)) {
                $model->recv_number = static::generateMrrNumber($model->company_id);
                $model->item_category = 1; // Yarn
                $model->entry_form = 1; // Yarn Receive
            }
        });
    }

    public static function generateMrrNumber($companyId) {
        $company = Company::find($companyId);
        $prefix = 'YRN-' . date('y');

        $lastReceive = static::where('company_id', $companyId)
            ->where('item_category', 1)
            ->whereYear('created_at', date('Y'))
            ->orderBy('recv_number_prefix_num', 'desc')
            ->first();

        $nextNum = $lastReceive ? $lastReceive->recv_number_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/YarnIssue.php
class YarnIssue extends Model
{
    protected $table = 'inv_issue_master';

    protected $fillable = [
        'issue_number', 'company_id', 'issue_basis', 'issue_purpose',
        'issue_date', 'booking_id', 'booking_no', 'challan_no',
        'store_id', 'knit_dye_source', 'knit_dye_company', 'location_id',
        'supplier_id', 'loan_party', 'sample_type', 'buyer_id',
        'style_ref', 'buyer_job_no', 'remarks', 'ready_to_approved'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'ready_to_approved' => 'boolean',
    ];

    // Scope for yarn issues
    public function scopeYarn($query) {
        return $query->where('item_category', 1)->where('entry_form', 3);
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function buyer() {
        return $this->belongsTo(Buyer::class, 'buyer_id');
    }

    public function transactions() {
        return $this->hasMany(InventoryTransaction::class, 'mst_id');
    }

    // Auto-generate issue number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->issue_number)) {
                $model->issue_number = static::generateIssueNumber($model->company_id);
                $model->item_category = 1; // Yarn
                $model->entry_form = 3; // Yarn Issue
            }
        });
    }
}

// app/Models/YarnProduct.php
class YarnProduct extends Model
{
    protected $table = 'product_details_master';

    protected $fillable = [
        'company_id', 'supplier_id', 'item_category_id', 'product_name_details',
        'lot', 'item_code', 'item_description', 'yarn_count_id',
        'yarn_comp_type1st', 'yarn_comp_percent1st', 'yarn_comp_type2nd',
        'yarn_comp_percent2nd', 'yarn_type', 'color', 'brand',
        'current_stock', 'avg_rate_per_unit', 'stock_value',
        'allocated_qnty', 'available_qnty', 're_order_label',
        'minimum_label', 'maximum_label'
    ];

    protected $casts = [
        'current_stock' => 'decimal:4',
        'avg_rate_per_unit' => 'decimal:4',
        'stock_value' => 'decimal:2',
        'allocated_qnty' => 'decimal:4',
        'available_qnty' => 'decimal:4',
        'yarn_comp_percent1st' => 'decimal:2',
        'yarn_comp_percent2nd' => 'decimal:2',
    ];

    // Scope for yarn products
    public function scopeYarn($query) {
        return $query->where('item_category_id', 1);
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function yarnCount() {
        return $this->belongsTo(YarnCount::class, 'yarn_count_id');
    }

    public function colorInfo() {
        return $this->belongsTo(Color::class, 'color');
    }

    public function transactions() {
        return $this->hasMany(InventoryTransaction::class, 'prod_id');
    }

    // Calculate available quantity
    public function getAvailableQuantityAttribute() {
        return $this->current_stock - $this->allocated_qnty;
    }

    // Update stock after transaction
    public function updateStock($quantity, $rate, $transactionType) {
        if ($transactionType == 1) { // Receive
            $this->current_stock += $quantity;
            $this->stock_value += ($quantity * $rate);
            $this->avg_rate_per_unit = $this->current_stock > 0 ?
                $this->stock_value / $this->current_stock : 0;
        } elseif ($transactionType == 2) { // Issue
            $this->current_stock -= $quantity;
            $this->stock_value -= ($quantity * $this->avg_rate_per_unit);
        }

        $this->available_qnty = $this->current_stock - $this->allocated_qnty;
        $this->save();
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/YarnReceiveRequest.php
class YarnReceiveRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_id' => 'required|exists:lib_company,id',
            'receive_basis' => 'required|integer|in:1,2,4',
            'receive_purpose' => 'required|integer',
            'receive_date' => 'required|date',
            'challan_no' => 'required|string|max:100',
            'store_id' => 'required|exists:lib_store_location,id',
            'supplier_id' => 'required|exists:lib_supplier,id',
            'currency_id' => 'required|integer',
            'exchange_rate' => 'required|numeric|min:0.0001',
            'source' => 'required|integer|in:1,2,3',

            // Yarn specifications
            'yarn_count_id' => 'required|exists:lib_yarn_count,id',
            'yarn_comp_type1st' => 'required|integer',
            'yarn_comp_percent1st' => 'required|numeric|min:1|max:100',
            'yarn_comp_type2nd' => 'nullable|integer',
            'yarn_comp_percent2nd' => 'nullable|numeric|min:0|max:99',
            'yarn_type' => 'required|integer',
            'color' => 'required|exists:lib_color,id',
            'lot' => 'required|string|max:100',

            // Quantity and rate
            'receive_qty' => 'required|numeric|min:0.0001',
            'rate' => 'required|numeric|min:0.0001',
            'dyeing_charge' => 'nullable|numeric|min:0',

            // Physical details
            'no_of_bags' => 'nullable|integer|min:0',
            'cone_per_bag' => 'nullable|integer|min:0',
            'weight_per_bag' => 'nullable|numeric|min:0',
            'weight_per_cone' => 'nullable|numeric|min:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate composition percentages
            $percent1 = $this->yarn_comp_percent1st ?? 0;
            $percent2 = $this->yarn_comp_percent2nd ?? 0;

            if (($percent1 + $percent2) != 100) {
                $validator->errors()->add('yarn_comp_percent1st', 'Total composition percentage must equal 100%');
            }

            // Validate second composition if percentage is provided
            if ($percent2 > 0 && !$this->yarn_comp_type2nd) {
                $validator->errors()->add('yarn_comp_type2nd', 'Second composition type is required when percentage is provided');
            }
        });
    }
}

// app/Http/Requests/YarnIssueRequest.php
class YarnIssueRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_id' => 'required|exists:lib_company,id',
            'issue_basis' => 'required|integer|in:1,2',
            'issue_purpose' => 'required|integer',
            'issue_date' => 'required|date',
            'store_id' => 'required|exists:lib_store_location,id',
            'supplier_id' => 'required|exists:lib_supplier,id',

            // Issue details
            'prod_id' => 'required|exists:product_details_master,id',
            'issue_qty' => 'required|numeric|min:0.0001',
            'lot' => 'required|string',

            // Conditional fields
            'booking_no' => 'required_if:issue_basis,1',
            'knit_dye_source' => 'nullable|integer',
            'knit_dye_company' => 'nullable|integer',
            'buyer_id' => 'nullable|exists:lib_buyer,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate stock availability
            if ($this->prod_id && $this->issue_qty) {
                $product = YarnProduct::find($this->prod_id);
                if ($product && $this->issue_qty > $product->available_quantity) {
                    $validator->errors()->add('issue_qty',
                        'Issue quantity cannot exceed available quantity: ' . $product->available_quantity);
                }
            }
        });
    }
}
```

### 3. Controller Structure
```php
// app/Http/Controllers/YarnReceiveController.php
class YarnReceiveController extends Controller
{
    public function create()
    {
        $companies = Company::active()->get();
        $receiveBasis = config('constants.receive_basis');
        $receivePurpose = config('constants.yarn_issue_purpose');
        $yarnCounts = YarnCount::active()->get();
        $compositions = config('constants.composition');
        $yarnTypes = config('constants.yarn_type');
        $colors = Color::active()->get();
        $currencies = config('constants.currency');
        $sources = config('constants.source');

        return view('inventory.yarn.receive.create', compact(
            'companies', 'receiveBasis', 'receivePurpose', 'yarnCounts',
            'compositions', 'yarnTypes', 'colors', 'currencies', 'sources'
        ));
    }

    public function store(YarnReceiveRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create or get product
            $product = $this->createOrGetProduct($request);

            // Create receive master
            $receive = YarnReceive::create($request->validated());

            // Create transaction
            $transaction = $this->createTransaction($receive, $product, $request);

            // Update product stock
            $product->updateStock(
                $request->receive_qty,
                $request->rate,
                1 // Receive transaction
            );

            DB::commit();
            return response()->json([
                'success' => true,
                'mrr_number' => $receive->recv_number,
                'message' => 'Yarn received successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    private function createOrGetProduct($request)
    {
        // Generate product name
        $productName = $this->generateProductName($request);

        // Check if product exists
        $product = YarnProduct::where([
            'company_id' => $request->company_id,
            'supplier_id' => $request->supplier_id,
            'lot' => $request->lot,
            'yarn_count_id' => $request->yarn_count_id,
            'yarn_comp_type1st' => $request->yarn_comp_type1st,
            'yarn_comp_percent1st' => $request->yarn_comp_percent1st,
            'yarn_type' => $request->yarn_type,
            'color' => $request->color,
        ])->first();

        if (!$product) {
            $product = YarnProduct::create([
                'company_id' => $request->company_id,
                'supplier_id' => $request->supplier_id,
                'item_category_id' => 1, // Yarn
                'product_name_details' => $productName,
                'lot' => $request->lot,
                'yarn_count_id' => $request->yarn_count_id,
                'yarn_comp_type1st' => $request->yarn_comp_type1st,
                'yarn_comp_percent1st' => $request->yarn_comp_percent1st,
                'yarn_comp_type2nd' => $request->yarn_comp_type2nd,
                'yarn_comp_percent2nd' => $request->yarn_comp_percent2nd,
                'yarn_type' => $request->yarn_type,
                'color' => $request->color,
                'brand' => $request->brand,
            ]);
        }

        return $product;
    }

    public function getExchangeRate($currency, $date)
    {
        $exchangeRate = ExchangeRate::where('currency_id', $currency)
            ->where('conversion_date', '<=', $date)
            ->orderBy('conversion_date', 'desc')
            ->first();

        return response()->json([
            'rate' => $exchangeRate ? $exchangeRate->conversion_rate : 1
        ]);
    }

    public function getIlePercentage($company, $source)
    {
        $ile = IleSetup::where('company_id', $company)
            ->where('source', $source)
            ->where('item_category', 1) // Yarn
            ->first();

        return response()->json([
            'ile_percent' => $ile ? $ile->standard_ile : 0
        ]);
    }
}
```

This completes the comprehensive Yarn Management documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns.
