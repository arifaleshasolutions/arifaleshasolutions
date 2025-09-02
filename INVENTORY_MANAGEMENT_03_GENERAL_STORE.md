# Inventory Management Module - General Store Sub-module

## Overview
The General Store module manages inventory for spare parts, machinery items, office supplies, and other general items. It consists of four main components: General Item Receive, General Item Issue, Store-to-Store Transfer, and Item Transfer. This system handles the complete lifecycle of general items from procurement to consumption, including multi-category item management, storage location tracking, and inter-store transfers.

## General Item Receive Form Structure

### Master Form: `genralitem_receive_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from general_item_receive.php line 269
var dataString = "txt_mrr_no*hidden_mrr_id*cbo_company_name*cbo_receive_basis*txt_receive_date*txt_challan_no*txt_lc_no*hidden_lc_id*cbo_store_name*cbo_supplier*cbo_currency*txt_exchange_rate*cbo_pay_mode*cbo_source*txt_wo_pi_req*txt_wo_pi_req_id*txt_remarks*cbo_item_category*cbo_item_group*txt_item_desc*txt_serial_no*txt_serial_qty*cbo_uom*txt_receive_qty*txt_rate*txt_ile*txt_amount*txt_book_currency*txt_order_qty*txt_warranty_date*txt_room*txt_rack*txt_self*txt_binbox*current_prod_id*txt_prod_id*update_id*txt_sup_ref*txt_referance";
```

#### Complete General Item Receive Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **MRR Number** | `txt_mrr_no` | text_boxes | **Yes** | - | readonly | Material Receive Record number |
| **MRR ID** | `hidden_mrr_id` | text_boxes | **Yes** | - | hidden | MRR ID reference |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads supplier/store | Company selection |
| **Receive Basis** | `cbo_receive_basis` | dropdown | **Yes** | - | onChange="fn_onCheckBasis()" | Receive basis (WO/PI/Independent/etc.) |
| **Receive Date** | `txt_receive_date` | datepicker | **Yes** | - | - | Receive date |
| **Challan No** | `txt_challan_no` | text_boxes | No | - | - | Supplier challan number |
| **L/C No** | `txt_lc_no` | text_boxes | Conditional | - | readonly, onDblClick popup | Letter of credit |
| **L/C ID** | `hidden_lc_id` | text_boxes | Conditional | - | hidden | L/C ID reference |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | - | - | Store selection |
| **Supplier** | `cbo_supplier` | dropdown | **Yes** | - | - | Supplier selection |
| **Currency** | `cbo_currency` | dropdown | **Yes** | - | onChange="get_php_form_data()" | Currency selection |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | **Yes** | - | onBlur="fn_calile()" | Exchange rate |
| **Pay Mode** | `cbo_pay_mode` | dropdown | No | - | - | Payment mode |
| **Source** | `cbo_source` | dropdown | **Yes** | - | onChange="fn_calile()" | Source (Local/Import) |
| **WO/PI/Req.No** | `txt_wo_pi_req` | text_boxes | Conditional | - | readonly, onDblClick popup | Work order/PI/Requisition |
| **WO/PI/Req ID** | `txt_wo_pi_req_id` | text_boxes | Conditional | - | hidden | WO/PI/Req ID reference |
| **Supplier Ref** | `txt_sup_ref` | text_boxes | No | - | - | Supplier reference |
| **Remarks** | `txt_remarks` | text_boxes | No | 255 | - | General remarks |

### Item Details Form

#### Item Specification Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Item Category** | `cbo_item_category` | dropdown | **Yes** | Item category selection |
| **Item Group** | `cbo_item_group` | dropdown | **Yes** | Item group selection |
| **Item Description** | `txt_item_desc` | text_boxes | **Yes** | Item description (popup) |
| **Item Code** | `txt_item_code` | text_boxes | No | Item code |
| **Serial No** | `txt_serial_no` | text_boxes | No | Serial number |
| **Serial Qty** | `txt_serial_qty` | text_boxes_numeric | No | Serial quantity |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Global Stock** | `txt_glob_stock` | text_boxes_numeric | No | Global stock (readonly) |

#### Quantity and Rate Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Receive Qty** | `txt_receive_qty` | text_boxes_numeric | **Yes** | Received quantity |
| **Rate** | `txt_rate` | text_boxes_numeric | **Yes** | Unit rate |
| **ILE** | `txt_ile` | text_boxes_numeric | No | Import License Entitlement |
| **Amount** | `txt_amount` | text_boxes_numeric | No | Total amount (calculated) |
| **Book Currency** | `txt_book_currency` | text_boxes_numeric | No | Amount in book currency |
| **Order Qty** | `txt_order_qty` | text_boxes_numeric | No | Order quantity |
| **Warranty Date** | `txt_warranty_date` | datepicker | No | Warranty expiry date |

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
| **Current Product ID** | `current_prod_id` | text_boxes | Current product ID |
| **Product ID** | `txt_prod_id` | text_boxes | Product master ID |
| **Update ID** | `update_id` | text_boxes | Update reference ID |
| **Reference** | `txt_referance` | text_boxes | Reference field |

## General Item Issue Form Structure

### Master Form: `generalitemissue_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for general item issue
var required_fields = "cbo_company_name*cbo_issue_basis*txt_issue_date*cbo_store_name*txt_item_desc*txt_issue_qnty";
```

#### Complete General Item Issue Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Issue Number** | `txt_issue_no` | text_boxes | **Yes** | Auto-generated issue number |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | Company selection |
| **Issue Basis** | `cbo_issue_basis` | dropdown | **Yes** | Issue basis (Requisition/Independent) |
| **Issue Date** | `txt_issue_date` | datepicker | **Yes** | Issue date |
| **Issue Purpose** | `cbo_issue_purpose` | dropdown | **Yes** | Issue purpose |
| **Issue Req. No** | `txt_issue_req_no` | text_boxes | Conditional | Issue requisition number |
| **Challan No** | `txt_challan_no` | text_boxes | No | Challan number |
| **Remarks** | `txt_remarks` | text_boxes | No | General remarks |

### Issue Item Details Form

#### Item Selection Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Item Description** | `txt_item_desc` | text_boxes | **Yes** | Item description (popup) |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | Store selection |
| **Buyer Order** | `txt_buyer_order` | text_boxes | No | Buyer order reference (popup) |
| **Order ID** | `txt_order_id` | text_boxes | No | Hidden order ID |
| **Item Category** | `cbo_item_category` | dropdown | **Yes** | Item category |
| **Item Group** | `cbo_item_group` | dropdown | **Yes** | Item group |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Serial No** | `txt_serial_no` | text_boxes | No | Serial number (popup) |
| **Serial ID** | `txt_serial_id` | text_boxes | No | Hidden serial ID |

#### Quantity and Location Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Issue Qnty** | `txt_issue_qnty` | text_boxes_numeric | **Yes** | Issue quantity |
| **Current Stock** | `txt_current_stock` | text_boxes_numeric | No | Current stock (readonly) |
| **Return Qty** | `txt_return_qty` | text_boxes_numeric | No | Return quantity |
| **Location** | `cbo_location` | dropdown | No | Location selection |
| **Department** | `cbo_department` | dropdown | No | Department selection |
| **Section** | `cbo_section` | dropdown | No | Section selection |

#### Storage Location Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Room** | `cbo_room` | dropdown | Room selection |
| **Rack** | `cbo_rack` | dropdown | Rack selection |
| **Shelf** | `cbo_self` | dropdown | Shelf selection |
| **Bin/Box** | `cbo_binbox` | dropdown | Bin/box selection |

#### Machine Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Machine Category** | `cbo_machine_category` | dropdown | Machine category |
| **Floor** | `cbo_floor_id` | dropdown | Floor selection |
| **Machine No** | `cbo_machine_name` | dropdown | Machine selection |

## Store-to-Store Transfer Form Structure

### Master Form: `transferEntry_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for store transfer
var required_fields = "cbo_company_id*txt_transfer_date*cbo_from_store*cbo_to_store*txt_item_desc*txt_transfer_qnty";
```

#### Complete Store Transfer Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Transfer System ID** | `txt_system_id` | text_boxes | **Yes** | Auto-generated or browse popup |
| **Company** | `cbo_company_id` | dropdown | **Yes** | Company selection |
| **Transfer Date** | `txt_transfer_date` | datepicker | **Yes** | Transfer date |
| **Challan No** | `txt_challan_no` | text_boxes | No | Challan number |
| **From Store** | `cbo_from_store` | dropdown | **Yes** | Source store |
| **To Store** | `cbo_to_store` | dropdown | **Yes** | Destination store |
| **Remarks** | `txt_remarks` | text_boxes | No | General remarks |

### Transfer Item Details Form

#### Item Selection Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Item Description** | `txt_item_desc` | text_boxes | **Yes** | Item description (popup) |
| **Yarn Lot** | `txt_yarn_lot` | text_boxes | No | Yarn lot (disabled) |
| **Transferred Qnty** | `txt_transfer_qnty` | text_boxes_numeric | **Yes** | Transfer quantity |
| **Supplier** | `txt_supplier` | text_boxes | No | Supplier (disabled) |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Rate** | `txt_rate` | text_boxes_numeric | **Yes** | Unit rate |
| **Transfer Value** | `txt_transfer_value` | text_boxes_numeric | No | Total value (calculated) |

#### Stock Information Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Current Stock** | `txt_current_stock` | text_boxes_numeric | Current stock (readonly) |
| **Available Qnty** | `txt_available_qnty` | text_boxes_numeric | Available quantity (readonly) |

## Database Schema

### Primary Table: `inv_receive_master` (General Item Receive Master)

```sql
CREATE TABLE inv_receive_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recv_number_prefix VARCHAR(100),
    recv_number_prefix_num INT,
    recv_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL DEFAULT 20, -- 20 for General Item Receive
    item_category INT NOT NULL, -- 4,8,9,10,11,15,16,17,18,19,20,21,22
    company_id INT NOT NULL,
    receive_basis INT NOT NULL,
    receive_purpose INT,
    receive_date DATE NOT NULL,
    booking_id INT,
    booking_no VARCHAR(100),
    challan_no VARCHAR(100),
    gate_entry_no VARCHAR(100),
    store_id INT NOT NULL,
    supplier_id INT NOT NULL,
    lc_no VARCHAR(100),
    lc_id INT,
    currency_id INT NOT NULL,
    exchange_rate DECIMAL(12,4) NOT NULL,
    source INT NOT NULL,
    supplier_referance VARCHAR(200),
    pay_mode INT,
    loan_party INT,
    location_id INT,
    remarks VARCHAR(500),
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
    INDEX idx_supplier (supplier_id),
    INDEX idx_item_category (item_category)
);
```

### Secondary Table: `inv_transaction` (General Item Transactions)

```sql
CREATE TABLE inv_transaction (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    receive_basis INT,
    pi_wo_batch_no INT,
    company_id INT NOT NULL,
    supplier_id INT,
    prod_id INT NOT NULL,
    item_category INT NOT NULL,
    transaction_type INT NOT NULL, -- 1=Receive, 2=Issue, 5=Transfer In, 6=Transfer Out
    transaction_date DATE NOT NULL,
    store_id INT NOT NULL,
    order_uom INT,
    order_qnty DECIMAL(12,4),
    order_rate DECIMAL(12,4),
    order_ile DECIMAL(5,2),
    order_ile_cost DECIMAL(12,2),
    order_amount DECIMAL(12,2),
    cons_uom INT,
    cons_quantity DECIMAL(12,4),
    cons_rate DECIMAL(12,4),
    cons_ile DECIMAL(5,2),
    cons_ile_cost DECIMAL(12,2),
    cons_amount DECIMAL(12,2),
    balance_qnty DECIMAL(12,4),
    balance_amount DECIMAL(12,2),
    room VARCHAR(50),
    rack VARCHAR(50),
    self VARCHAR(50),
    bin_box VARCHAR(50),
    expire_date DATE,
    remarks VARCHAR(500),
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
    INDEX idx_item_category (item_category)
);
```

### Issue Master Table: `inv_issue_master`

```sql
CREATE TABLE inv_issue_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    issue_number_prefix VARCHAR(100),
    issue_number_prefix_num INT,
    issue_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL DEFAULT 21, -- 21 for General Item Issue
    item_category INT NOT NULL,
    company_id INT NOT NULL,
    issue_basis INT NOT NULL,
    issue_purpose INT NOT NULL,
    issue_date DATE NOT NULL,
    req_no VARCHAR(100),
    challan_no VARCHAR(100),
    store_id INT NOT NULL,
    location_id INT,
    department_id INT,
    section_id INT,
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (store_id) REFERENCES lib_store_location(id),
    INDEX idx_issue_number (issue_number),
    INDEX idx_company_date (company_id, issue_date),
    INDEX idx_item_category (item_category)
);
```

### Transfer Master Table: `inv_item_transfer_mst`

```sql
CREATE TABLE inv_item_transfer_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transfer_prefix VARCHAR(100),
    transfer_prefix_number INT,
    transfer_system_id VARCHAR(100) NOT NULL UNIQUE,
    company_id INT NOT NULL,
    transfer_date DATE NOT NULL,
    challan_no VARCHAR(100),
    from_store_id INT NOT NULL,
    to_store_id INT NOT NULL,
    transfer_criteria INT DEFAULT 1, -- 1=Store to Store
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (from_store_id) REFERENCES lib_store_location(id),
    FOREIGN KEY (to_store_id) REFERENCES lib_store_location(id),
    INDEX idx_transfer_system_id (transfer_system_id),
    INDEX idx_company_date (company_id, transfer_date)
);
```

### Transfer Details Table: `inv_item_transfer_dtls`

```sql
CREATE TABLE inv_item_transfer_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    from_prod_id INT NOT NULL,
    to_prod_id INT NOT NULL,
    item_group INT,
    from_store INT NOT NULL,
    to_store INT NOT NULL,
    item_category INT NOT NULL,
    transfer_qnty DECIMAL(12,4) NOT NULL,
    rate DECIMAL(12,4) NOT NULL,
    transfer_value DECIMAL(12,2) NOT NULL,
    uom INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (mst_id) REFERENCES inv_item_transfer_mst(id),
    FOREIGN KEY (from_prod_id) REFERENCES product_details_master(id),
    FOREIGN KEY (to_prod_id) REFERENCES product_details_master(id),
    FOREIGN KEY (from_store) REFERENCES lib_store_location(id),
    FOREIGN KEY (to_store) REFERENCES lib_store_location(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_from_prod (from_prod_id),
    INDEX idx_to_prod (to_prod_id)
);
```

### Serial Number Details Table: `inv_serial_no_details`

```sql
CREATE TABLE inv_serial_no_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recv_trans_id INT,
    issue_trans_id INT,
    prod_id INT NOT NULL,
    serial_no VARCHAR(100) NOT NULL,
    is_issued TINYINT DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (recv_trans_id) REFERENCES inv_transaction(id),
    FOREIGN KEY (issue_trans_id) REFERENCES inv_transaction(id),
    FOREIGN KEY (prod_id) REFERENCES product_details_master(id),
    INDEX idx_serial_no (serial_no),
    INDEX idx_prod_id (prod_id),
    INDEX idx_is_issued (is_issued)
);
```

## Business Logic Examples

### 1. General Item Receive Validation
```javascript
function fnc_general_item_receive_entry(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*cbo_receive_basis*txt_receive_date*cbo_store_name*cbo_supplier*cbo_currency*txt_exchange_rate*cbo_source','Company*Receive Basis*Receive Date*Store Name*Supplier*Currency*Exchange Rate*Source')==false) {
        return;
    }

    // Item details validation
    if(form_validation('cbo_item_category*cbo_item_group*txt_item_desc*cbo_uom*txt_receive_qty*txt_rate','Item Category*Item Group*Item Description*UOM*Receive Qty*Rate')==false) {
        return;
    }

    // Quantity validation
    var receive_qty = $('#txt_receive_qty').val()*1;
    if(receive_qty <= 0) {
        alert("Receive quantity must be greater than zero");
        return;
    }

    // Rate validation
    var rate = $('#txt_rate').val()*1;
    if(rate <= 0) {
        alert("Rate must be greater than zero");
        return;
    }

    // Serial number validation
    var serial_no = $('#txt_serial_no').val();
    var serial_qty = $('#txt_serial_qty').val()*1;
    if(serial_no != "" && serial_qty != receive_qty) {
        alert("Serial quantity must equal receive quantity");
        return;
    }
}
```

### 2. ILE Calculation
```javascript
function fn_calile() {
    var company_id = $('#cbo_company_name').val();
    var source = $('#cbo_source').val();
    var rate = $('#txt_rate').val()*1;
    var exchange_rate = $('#txt_exchange_rate').val()*1;
    var receive_qty = $('#txt_receive_qty').val()*1;

    if(company_id != 0 && source != 0) {
        var ile_response = return_global_ajax_value(company_id+"**"+source, 'get_ile_load', '', 'requires/general_item_receive_controller');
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

### 3. General Item Issue Validation
```javascript
function fnc_general_item_issue_entry(operation) {
    if(operation == 2) {
        show_msg('13');
        return;
    }

    if(form_validation('cbo_company_name*cbo_issue_basis*txt_issue_date*cbo_store_name*txt_item_desc*txt_issue_qnty','Company*Issue Basis*Issue Date*Store Name*Item Description*Issue Qnty') == false) {
        return;
    }

    // Stock validation
    var issue_qnty = $('#txt_issue_qnty').val()*1;
    var current_stock = $('#txt_current_stock').val()*1;

    if(issue_qnty > current_stock) {
        alert("Issue quantity cannot exceed current stock. Current stock: " + current_stock);
        return;
    }

    if(issue_qnty <= 0) {
        alert("Issue quantity must be greater than zero");
        return;
    }

    // Serial number validation
    var serial_no = $('#txt_serial_no').val();
    if(serial_no != "") {
        // Validate serial number availability
        var serial_check = return_global_ajax_value(serial_no, 'check_serial_no', '', 'requires/general_item_issue_controller');
        if(serial_check == 0) {
            alert("Serial number not available");
            return;
        }
    }
}
```

### 4. Store Transfer Validation
```javascript
function fnc_general_transfer_entry(operation) {
    if(operation == 2) {
        show_msg('13');
        return;
    }

    if(form_validation('cbo_company_id*txt_transfer_date*cbo_from_store*cbo_to_store*txt_item_desc*txt_transfer_qnty','Company*Transfer Date*From Store*To Store*Item Description*Transfer Qnty') == false) {
        return;
    }

    // Same store validation
    var from_store = $('#cbo_from_store').val();
    var to_store = $('#cbo_to_store').val();

    if(from_store == to_store) {
        alert("From store and To store cannot be same");
        return;
    }

    // Stock validation
    var transfer_qnty = $('#txt_transfer_qnty').val()*1;
    var current_stock = $('#txt_current_stock').val()*1;

    if(transfer_qnty > current_stock) {
        alert("Transfer quantity cannot exceed current stock. Current stock: " + current_stock);
        return;
    }

    if(transfer_qnty <= 0) {
        alert("Transfer quantity must be greater than zero");
        return;
    }
}
```

### 5. Calculate Transfer Value
```javascript
function calculate_value() {
    var transfer_qnty = $('#txt_transfer_qnty').val()*1;
    var rate = $('#txt_rate').val()*1;

    var transfer_value = transfer_qnty * rate;
    $('#txt_transfer_value').val(transfer_value.toFixed(2));
}
```

### 6. Room/Rack/Shelf/Box Loading
```javascript
function fn_room_rack_self_box() {
    var company_id = $('#cbo_company_name').val();
    var store_id = $('#cbo_store_name').val();
    var room = $('#cbo_room').val();
    var rack = $('#cbo_rack').val();
    var self = $('#cbo_self').val();

    if(room != 0) {
        load_drop_down('requires/general_item_issue_controller', company_id+'_'+store_id+'_'+room, 'load_drop_down_rack', 'rack_td');
    }

    if(rack != 0) {
        load_drop_down('requires/general_item_issue_controller', company_id+'_'+store_id+'_'+room+'_'+rack, 'load_drop_down_self', 'self_td');
    }

    if(self != 0) {
        load_drop_down('requires/general_item_issue_controller', company_id+'_'+store_id+'_'+room+'_'+rack+'_'+self, 'load_drop_down_binbox', 'binbox_td');
    }
}
```

## Dropdown Options

### Receive Basis Options
```php
$receive_basis_arr = array(1=>"Work Order",2=>"PI",4=>"Independent",6=>"Opening Balance",7=>"Requisition");
```

### Issue Basis Options
```php
$issue_basis = array(1=>"Requisition",2=>"Independent");
```

### Issue Purpose Options
```php
$general_issue_purpose = array(1=>"General Use",2=>"Maintenance",3=>"Sample",4=>"R&D",5=>"Others");
```

### Item Category Options (General Store)
```php
$item_category = array(
    4 => "Accessories",
    8 => "General Item",
    9 => "Spare Parts",
    10 => "Electrical",
    11 => "Maintenance",
    15 => "Chemicals",
    16 => "Dyes",
    17 => "Auxiliary Chemicals",
    18 => "Spare Parts",
    19 => "Stationary",
    20 => "Packing Materials",
    21 => "Others",
    22 => "Printing & Stationary"
);
```

### Pay Mode Options
```php
$pay_mode = array(1=>"Credit",2=>"Import",3=>"In House",4=>"Cash",5=>"Within Group");
```

### Source Options
```php
$source = array(1=>"Abroad",2=>"EPZ",3=>"Non-EPZ");
```

### Currency Options
```php
$currency = array(1=>"Taka",2=>"USD",3=>"EURO",4=>"CHF",5=>"SGD",6=>"Pound",7=>"YEN");
```

### Machine Category Options
```php
$machine_category = array(1=>"Knitting",2=>"Dyeing",3=>"Finishing",4=>"Cutting",5=>"Sewing",6=>"Others");
```

## Sample Data Examples

### Typical General Item Receive Entry
```
MRR Number: GIR-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Receive Basis: Work Order
Receive Date: 2024-01-20
Challan No: SUP-CH-001
L/C No: LC-2024-001
Store Name: General Store
Supplier: XYZ Trading Co.
Currency: USD
Exchange Rate: 84.50
Pay Mode: Credit
Source: Non-EPZ
WO/PI/Req.No: WO-2024-001
Supplier Ref: SUP-REF-001
Remarks: Spare parts for maintenance

Item Details:
Item Category: Spare Parts
Item Group: Electrical Parts
Item Description: Motor Bearing 6205
Item Code: MTR-BRG-6205
Serial No: SN-001, SN-002, SN-003
UOM: Pcs
Global Stock: 50 Pcs

Quantity & Rate:
Receive Qty: 10 Pcs
Rate: $15.00/Pcs
ILE: $0.75
Amount: $157.50
Book Currency: ৳13,308.75
Order Qty: 10 Pcs
Warranty Date: 2025-01-20

Storage Location:
Room: 101
Rack: A-01
Shelf: 01
Bin/Box: 001
```

### Typical General Item Issue Entry
```
Issue Number: GII-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Issue Basis: Requisition
Issue Date: 2024-01-25
Issue Purpose: Maintenance
Issue Req. No: REQ-2024-001
Challan No: ISS-CH-001
Remarks: Motor bearing replacement

Issue Details:
Item Description: Motor Bearing 6205
Store Name: General Store
Buyer Order: HM-PO-2024-001
Item Category: Spare Parts
Item Group: Electrical Parts
UOM: Pcs
Serial No: SN-001

Quantity & Location:
Issue Qnty: 2 Pcs
Current Stock: 60 Pcs
Return Qty: 0 Pcs
Location: Factory-1
Department: Maintenance
Section: Electrical

Storage Location:
Room: 101
Rack: A-01
Shelf: 01
Bin/Box: 001

Machine Details:
Machine Category: Knitting
Floor: 2nd Floor
Machine No: KNT-001
```

### Typical Store Transfer Entry
```
Transfer System ID: STR-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Transfer Date: 2024-01-30
Challan No: TRF-CH-001
From Store: General Store
To Store: Maintenance Store
Remarks: Transfer for maintenance use

Transfer Details:
Item Description: Motor Bearing 6205
Yarn Lot: N/A
Transferred Qnty: 5 Pcs
Supplier: XYZ Trading Co.
UOM: Pcs
Rate: $15.00/Pcs
Transfer Value: $75.00

Stock Information:
Current Stock: 58 Pcs
Available Qnty: 58 Pcs
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/GeneralItemReceive.php
class GeneralItemReceive extends Model
{
    protected $table = 'inv_receive_master';

    protected $fillable = [
        'recv_number', 'company_id', 'receive_basis', 'receive_purpose',
        'receive_date', 'booking_id', 'booking_no', 'challan_no',
        'gate_entry_no', 'store_id', 'supplier_id', 'lc_no', 'lc_id',
        'currency_id', 'exchange_rate', 'source', 'supplier_referance',
        'pay_mode', 'loan_party', 'location_id', 'remarks'
    ];

    protected $casts = [
        'receive_date' => 'date',
        'exchange_rate' => 'decimal:4',
    ];

    // Scope for general item receives
    public function scopeGeneralItems($query) {
        return $query->whereIn('item_category', [4,8,9,10,11,15,16,17,18,19,20,21,22])
                    ->where('entry_form', 20);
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
                $model->entry_form = 20; // General Item Receive
            }
        });
    }

    public static function generateMrrNumber($companyId) {
        $company = Company::find($companyId);
        $prefix = 'GIR-' . date('y');

        $lastReceive = static::where('company_id', $companyId)
            ->where('entry_form', 20)
            ->whereYear('created_at', date('Y'))
            ->orderBy('recv_number_prefix_num', 'desc')
            ->first();

        $nextNum = $lastReceive ? $lastReceive->recv_number_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/GeneralItemIssue.php
class GeneralItemIssue extends Model
{
    protected $table = 'inv_issue_master';

    protected $fillable = [
        'issue_number', 'company_id', 'issue_basis', 'issue_purpose',
        'issue_date', 'req_no', 'challan_no', 'store_id', 'location_id',
        'department_id', 'section_id', 'remarks'
    ];

    protected $casts = [
        'issue_date' => 'date',
    ];

    // Scope for general item issues
    public function scopeGeneralItems($query) {
        return $query->whereIn('item_category', [4,8,9,10,11,15,16,17,18,19,20,21,22])
                    ->where('entry_form', 21);
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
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
                $model->entry_form = 21; // General Item Issue
            }
        });
    }

    public static function generateIssueNumber($companyId) {
        $prefix = 'GII-' . date('y');

        $lastIssue = static::where('company_id', $companyId)
            ->where('entry_form', 21)
            ->whereYear('created_at', date('Y'))
            ->orderBy('issue_number_prefix_num', 'desc')
            ->first();

        $nextNum = $lastIssue ? $lastIssue->issue_number_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/ItemTransfer.php
class ItemTransfer extends Model
{
    protected $table = 'inv_item_transfer_mst';

    protected $fillable = [
        'transfer_system_id', 'company_id', 'transfer_date', 'challan_no',
        'from_store_id', 'to_store_id', 'transfer_criteria', 'remarks'
    ];

    protected $casts = [
        'transfer_date' => 'date',
    ];

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function fromStore() {
        return $this->belongsTo(Store::class, 'from_store_id');
    }

    public function toStore() {
        return $this->belongsTo(Store::class, 'to_store_id');
    }

    public function transferDetails() {
        return $this->hasMany(ItemTransferDetail::class, 'mst_id');
    }

    public function transactions() {
        return $this->hasMany(InventoryTransaction::class, 'mst_id');
    }

    // Auto-generate transfer number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->transfer_system_id)) {
                $model->transfer_system_id = static::generateTransferNumber($model->company_id);
            }
        });
    }

    public static function generateTransferNumber($companyId) {
        $prefix = 'STR-' . date('y');

        $lastTransfer = static::where('company_id', $companyId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('transfer_prefix_number', 'desc')
            ->first();

        $nextNum = $lastTransfer ? $lastTransfer->transfer_prefix_number + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/ItemTransferDetail.php
class ItemTransferDetail extends Model
{
    protected $table = 'inv_item_transfer_dtls';

    protected $fillable = [
        'mst_id', 'from_prod_id', 'to_prod_id', 'item_group', 'from_store',
        'to_store', 'item_category', 'transfer_qnty', 'rate', 'transfer_value', 'uom'
    ];

    protected $casts = [
        'transfer_qnty' => 'decimal:4',
        'rate' => 'decimal:4',
        'transfer_value' => 'decimal:2',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(ItemTransfer::class, 'mst_id');
    }

    public function fromProduct() {
        return $this->belongsTo(GeneralProduct::class, 'from_prod_id');
    }

    public function toProduct() {
        return $this->belongsTo(GeneralProduct::class, 'to_prod_id');
    }

    public function fromStoreInfo() {
        return $this->belongsTo(Store::class, 'from_store');
    }

    public function toStoreInfo() {
        return $this->belongsTo(Store::class, 'to_store');
    }

    // Auto-calculate transfer value
    protected static function boot() {
        parent::boot();

        static::saving(function ($model) {
            $model->transfer_value = $model->transfer_qnty * $model->rate;
        });
    }
}

// app/Models/SerialNumber.php
class SerialNumber extends Model
{
    protected $table = 'inv_serial_no_details';

    protected $fillable = [
        'recv_trans_id', 'issue_trans_id', 'prod_id', 'serial_no', 'is_issued'
    ];

    protected $casts = [
        'is_issued' => 'boolean',
    ];

    // Relationships
    public function receiveTransaction() {
        return $this->belongsTo(InventoryTransaction::class, 'recv_trans_id');
    }

    public function issueTransaction() {
        return $this->belongsTo(InventoryTransaction::class, 'issue_trans_id');
    }

    public function product() {
        return $this->belongsTo(GeneralProduct::class, 'prod_id');
    }

    // Scope for available serial numbers
    public function scopeAvailable($query) {
        return $query->where('is_issued', false);
    }

    // Mark as issued
    public function markAsIssued($issueTransId) {
        $this->update([
            'is_issued' => true,
            'issue_trans_id' => $issueTransId
        ]);
    }
}
```

This completes the comprehensive General Store documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for general store inventory management.

This completes the second part of the comprehensive General Store documentation. The documentation includes database schema, business logic examples, and dropdown options needed for Laravel migration.
