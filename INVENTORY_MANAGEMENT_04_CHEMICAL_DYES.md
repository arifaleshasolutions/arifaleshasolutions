# Inventory Management Module - Chemical Dyes Sub-module

## Overview
The Chemical Dyes module manages inventory for chemicals, dyes, and auxiliary chemicals used in textile dyeing and finishing processes. It consists of two main components: Chemical Dyes Receive and Chemical Dyes Issue. This system handles the complete lifecycle of chemical and dye materials from procurement to consumption, including recipe-based issue, batch management, color matching, safety compliance, and formula management.

## Chemical Dyes Receive Form Structure

### Master Form: `chemicaldyesreceive_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from chemical_dyes_receive.php
var required_fields = "cbo_company_name*cbo_receive_basis*txt_receive_date*txt_challan_no*cbo_store_name*cbo_supplier*cbo_currency*txt_exchange_rate*cbo_source";
```

#### Complete Chemical Dyes Receive Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **MRR Number** | `txt_mrr_no` | text_boxes | **Yes** | - | readonly | Material Receive Record number |
| **Update ID** | `update_id` | text_boxes | **Yes** | - | hidden | Update reference ID |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads supplier/store/location | Company selection |
| **Receive Basis** | `cbo_receive_basis` | dropdown | **Yes** | - | onChange="fn_independent()" | Receive basis (WO/PI/Independent/etc.) |
| **WO/PI** | `txt_wo_pi` | text_boxes | Conditional | - | readonly, onDblClick popup | Work order/PI reference |
| **WO/PI ID** | `txt_wo_pi_id` | text_boxes | Conditional | - | hidden | Work order/PI ID |
| **Receive Purpose** | `cbo_receive_purpose` | dropdown | No | - | - | Receive purpose |
| **Loan Party** | `cbo_loan_party` | dropdown | No | - | - | Loan party selection |
| **Gate Entry No** | `txt_gate_entry` | text_boxes | No | - | onDblClick popup | Gate entry reference |
| **Receive Date** | `txt_receive_date` | datepicker | **Yes** | - | onChange="check_exchange_rate()" | Receive date |
| **Challan No** | `txt_challan_no` | text_boxes | **Yes** | - | - | Supplier challan number |
| **Location** | `cbo_location_name` | dropdown | No | - | - | Location selection |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | - | - | Store selection |
| **Supplier** | `cbo_supplier` | dropdown | **Yes** | - | - | Supplier selection |
| **Currency** | `cbo_currency` | dropdown | **Yes** | - | onChange="check_exchange_rate()" | Currency selection |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | **Yes** | - | disabled after currency change | Exchange rate |
| **Pay Mode** | `cbo_pay_mode` | dropdown | No | - | - | Payment mode |
| **Source** | `cbo_source` | dropdown | **Yes** | - | onChange="fn_calile()" | Source (Local/Import) |
| **L/C No** | `txt_lc_no` | text_boxes | Conditional | - | readonly, onDblClick popup | Letter of credit |
| **L/C ID** | `hidden_lc_id` | text_boxes | Conditional | - | hidden | L/C ID reference |
| **Supplier Ref** | `txt_sup_ref` | text_boxes | No | - | - | Supplier reference |
| **Remarks** | `txt_remarks` | text_boxes | No | - | - | General remarks |

### Chemical/Dyes Details Form

#### Item Specification Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Item Category** | `cbo_item_category_id` | dropdown | **Yes** | Item category (Chemicals/Dyes/Auxiliary) |
| **Item Group** | `cbo_item_group_id` | dropdown | **Yes** | Item group selection |
| **Item Description** | `txt_description` | text_boxes | **Yes** | Item description (popup) |
| **Product ID** | `txt_product_id` | text_boxes | **Yes** | Hidden product ID |
| **Lot/Batch** | `txt_lot` | text_boxes | **Yes** | Lot/batch number |
| **UOM** | `cbo_uom` | dropdown | **Yes** | Unit of measurement |
| **Global Stock** | `txt_glob_stock` | text_boxes_numeric | No | Global stock (readonly) |

#### Quantity and Rate Fields

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Receive Qty** | `txt_receive_qty` | text_boxes_numeric | **Yes** | Received quantity |
| **Rate** | `txt_rate` | text_boxes_numeric | **Yes** | Unit rate |
| **ILE%** | `txt_ile` | text_boxes_numeric | No | Import License Entitlement (readonly) |
| **Amount** | `txt_amount` | text_boxes_numeric | No | Total amount (calculated) |
| **Book Currency** | `txt_book_currency` | text_boxes_numeric | No | Amount in book currency |
| **Balance Order Qty** | `txt_bla_order_qty` | text_boxes_numeric | No | Balance order quantity |
| **Expire Date** | `txt_expire_date` | datepicker | No | Expiry date |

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
| **Update Details ID** | `update_dtls_id` | text_boxes | Update details reference |

## Chemical Dyes Issue Form Structure

### Master Form: `chemicaldyesissue_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for chemical dyes issue
var required_fields = "cbo_company_name*cbo_issue_basis*txt_issue_date*cbo_sub_process";
```

#### Complete Chemical Dyes Issue Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Issue Number** | `txt_mrr_no` | text_boxes | **Yes** | Auto-generated issue number |
| **Update ID** | `update_id` | text_boxes | **Yes** | Hidden update ID |
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | Company selection |
| **Location** | `cbo_location_name` | dropdown | No | Location selection |
| **Issue Basis** | `cbo_issue_basis` | dropdown | **Yes** | Issue basis (Requisition/Recipe/etc.) |
| **Req. No** | `txt_req_no` | text_boxes | Conditional | Requisition number (popup) |
| **Req. ID** | `txt_req_id` | text_boxes | Conditional | Hidden requisition ID |
| **Batch No** | `txt_batch_no` | text_boxes | Conditional | Batch number (popup) |
| **Batch ID** | `txt_batch_id` | text_boxes | Conditional | Hidden batch ID |
| **Issue Purpose** | `cbo_issue_purpose` | dropdown | **Yes** | Issue purpose |
| **Loan Party** | `cbo_loan_party` | dropdown | Conditional | Loan party |
| **Dyeing Source** | `cbo_dying_source` | dropdown | Conditional | Dyeing source |
| **Dyeing Company** | `cbo_dying_company` | dropdown | Conditional | Dyeing company |
| **Challan No** | `txt_challan_no` | text_boxes | No | Challan number |
| **Issue Date** | `txt_issue_date` | datepicker | **Yes** | Issue date |
| **Recipe No** | `txt_recipe_no` | text_boxes | Conditional | Recipe number (popup) |
| **Recipe ID** | `txt_recipe_id` | text_boxes | Conditional | Hidden recipe ID |
| **Order No** | `txt_order_no` | text_boxes | No | Order number (readonly) |
| **Order ID** | `hidden_order_id` | text_boxes | No | Hidden order ID |
| **Buyer Name** | `cbo_buyer_name` | dropdown | No | Buyer selection (readonly) |
| **Style No** | `txt_style_no` | text_boxes | No | Style number (readonly) |
| **Sub Process** | `cbo_sub_process` | dropdown | **Yes** | Sub-process selection |
| **Store Name** | `cbo_store_name` | dropdown | **Yes** | Store selection |
| **Machine Name** | `txt_machine_name` | text_boxes | No | Machine name (popup) |
| **Machine ID** | `txt_machine_id` | text_boxes | No | Hidden machine ID |

### Recipe/Batch Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Batch Weight** | `txt_batch_weight` | text_boxes_numeric | Batch weight (readonly) |
| **Total Liquor** | `txt_tot_liquor` | text_boxes_numeric | Total liquor (readonly) |

## Database Schema

### Primary Table: `inv_receive_master` (Chemical Dyes Receive Master)

```sql
CREATE TABLE inv_receive_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recv_number_prefix VARCHAR(100),
    recv_number_prefix_num INT,
    recv_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL DEFAULT 4, -- 4 for Chemical Dyes Receive
    item_category INT NOT NULL, -- 5=Chemicals, 6=Dyes, 7=Auxiliary Chemicals
    company_id INT NOT NULL,
    receive_basis INT NOT NULL,
    receive_purpose INT,
    receive_date DATE NOT NULL,
    booking_id INT,
    booking_no VARCHAR(100),
    challan_no VARCHAR(100) NOT NULL,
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

### Secondary Table: `inv_transaction` (Chemical Dyes Transactions)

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
    transaction_type INT NOT NULL, -- 1=Receive, 2=Issue, 3=Receive Return, 4=Issue Return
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
    batch_lot VARCHAR(100),
    expire_date DATE,
    remarks VARCHAR(500),
    requisition_no VARCHAR(100),
    batch_id INT,
    issue_challan_no VARCHAR(100),
    machine_category INT,
    machine_id INT,
    department_id INT,
    section_id INT,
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
    FOREIGN KEY (batch_id) REFERENCES pro_batch_create_mst(id),
    INDEX idx_prod_store (prod_id, store_id),
    INDEX idx_transaction_date (transaction_date),
    INDEX idx_transaction_type (transaction_type),
    INDEX idx_item_category (item_category),
    INDEX idx_batch_lot (batch_lot)
);
```

### Issue Master Table: `inv_issue_master`

```sql
CREATE TABLE inv_issue_master (
    id INT PRIMARY KEY AUTO_INCREMENT,
    issue_number_prefix VARCHAR(100),
    issue_number_prefix_num INT,
    issue_number VARCHAR(100) NOT NULL UNIQUE,
    entry_form INT NOT NULL DEFAULT 5, -- 5 for Chemical Dyes Issue
    item_category INT NOT NULL,
    company_id INT NOT NULL,
    issue_basis INT NOT NULL,
    issue_purpose INT NOT NULL,
    issue_date DATE NOT NULL,
    req_no VARCHAR(100),
    req_id INT,
    batch_no VARCHAR(100),
    batch_id INT,
    recipe_id INT,
    challan_no VARCHAR(100),
    store_id INT NOT NULL,
    knit_dye_source INT,
    knit_dye_company INT,
    location_id INT,
    loan_party INT,
    machine_id INT,
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (store_id) REFERENCES lib_store_location(id),
    FOREIGN KEY (batch_id) REFERENCES pro_batch_create_mst(id),
    FOREIGN KEY (recipe_id) REFERENCES pro_recipe_entry_mst(id),
    INDEX idx_issue_number (issue_number),
    INDEX idx_company_date (company_id, issue_date),
    INDEX idx_batch_id (batch_id),
    INDEX idx_recipe_id (recipe_id)
);
```

### Chemical Dyes Issue Details Table: `dyes_chem_issue_dtls`

```sql
CREATE TABLE dyes_chem_issue_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    trans_id INT NOT NULL,
    requ_no VARCHAR(100),
    batch_id INT,
    recipe_id INT,
    requisition_basis INT,
    sub_process INT NOT NULL,
    product_id INT NOT NULL,
    item_category INT NOT NULL,
    dose_base INT,
    ratio DECIMAL(12,4),
    recipe_qnty DECIMAL(12,4),
    adjust_percent DECIMAL(5,2),
    adjust_type INT,
    required_qnty DECIMAL(12,4),
    req_qny_edit DECIMAL(12,4),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (mst_id) REFERENCES inv_issue_master(id),
    FOREIGN KEY (trans_id) REFERENCES inv_transaction(id),
    FOREIGN KEY (batch_id) REFERENCES pro_batch_create_mst(id),
    FOREIGN KEY (recipe_id) REFERENCES pro_recipe_entry_mst(id),
    FOREIGN KEY (product_id) REFERENCES product_details_master(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_batch_id (batch_id),
    INDEX idx_recipe_id (recipe_id),
    INDEX idx_sub_process (sub_process)
);
```

### Recipe Master Table: `pro_recipe_entry_mst`

```sql
CREATE TABLE pro_recipe_entry_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipe_no VARCHAR(100) NOT NULL UNIQUE,
    recipe_date DATE NOT NULL,
    company_id INT NOT NULL,
    location_id INT,
    recipe_description VARCHAR(500),
    batch_id INT,
    method INT,
    recipe_for INT,
    style_or_order INT,
    booking_id INT,
    total_liquor DECIMAL(12,4),
    batch_ratio DECIMAL(12,4),
    liquor_ratio DECIMAL(12,4),
    remarks VARCHAR(500),
    buyer_id INT,
    color_id INT,
    color_range INT,
    labdip_no VARCHAR(100),
    copy_from INT,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (company_id) REFERENCES lib_company(id),
    FOREIGN KEY (batch_id) REFERENCES pro_batch_create_mst(id),
    FOREIGN KEY (buyer_id) REFERENCES lib_buyer(id),
    FOREIGN KEY (color_id) REFERENCES lib_color(id),
    INDEX idx_recipe_no (recipe_no),
    INDEX idx_batch_id (batch_id),
    INDEX idx_company_date (company_id, recipe_date)
);
```

### Recipe Details Table: `pro_recipe_entry_dtls`

```sql
CREATE TABLE pro_recipe_entry_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    prod_id INT NOT NULL,
    item_group_id INT,
    sub_group_name VARCHAR(200),
    item_description VARCHAR(500),
    dose_base INT,
    ratio DECIMAL(12,4),
    recipe_qnty DECIMAL(12,4),
    adjust_percent DECIMAL(5,2),
    adjust_type INT,
    required_qnty DECIMAL(12,4),
    req_qny_edit DECIMAL(12,4),
    item_lot VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (mst_id) REFERENCES pro_recipe_entry_mst(id),
    FOREIGN KEY (prod_id) REFERENCES product_details_master(id),
    FOREIGN KEY (item_group_id) REFERENCES lib_item_group(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_prod_id (prod_id)
);
```

## Business Logic Examples

### 1. Chemical Dyes Receive Validation
```javascript
function fnc_chemical_dyes_receive_entry(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*cbo_receive_basis*txt_receive_date*txt_challan_no*cbo_store_name*cbo_supplier*cbo_currency*txt_exchange_rate*cbo_source','Company*Receive Basis*Receive Date*Challan No*Store Name*Supplier*Currency*Exchange Rate*Source')==false) {
        return;
    }

    // Item details validation
    if(form_validation('cbo_item_category_id*cbo_item_group_id*txt_description*txt_lot*cbo_uom*txt_receive_qty*txt_rate','Item Category*Item Group*Item Description*Lot*UOM*Receive Qty*Rate')==false) {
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

    // Expiry date validation for chemicals
    var item_category = $('#cbo_item_category_id').val();
    var expire_date = $('#txt_expire_date').val();
    if((item_category == 5 || item_category == 6 || item_category == 7) && expire_date == "") {
        alert("Expire date is required for chemicals and dyes");
        return;
    }
}
```

### 2. Exchange Rate Check
```javascript
function check_exchange_rate() {
    var cbo_currency = $('#cbo_currency').val();
    var receive_date = $('#txt_receive_date').val();
    var response = return_global_ajax_value(cbo_currency+"**"+receive_date, 'check_conversion_rate', '', 'requires/chemical_dyes_receive_controller');
    var response = response.split("_");

    fn_calile();
    $('#txt_exchange_rate').val("");
    $('#txt_exchange_rate').val(response[1]);
    $('#txt_exchange_rate').attr('disabled','disabled');
}
```

### 3. Chemical Dyes Issue Validation
```javascript
function fnc_chemical_dyes_issue_entry(operation) {
    if(operation == 2) {
        show_msg('13');
        return;
    }

    // Check for posted account
    var hidden_posted_account = $('#hidden_posted_account').val();
    if(hidden_posted_account == 1) {
        alert("Already Posted In Accounting. Save Update Delete Restricted.");
        return;
    }

    // Basic validation
    if($('#cbo_issue_basis').val() == 7 && $('#cbo_issue_purpose').val() == 13) {
        if(form_validation('cbo_company_name*cbo_issue_basis*txt_issue_date','Company Name*Issue Basis*Issue Date') == false) {
            return;
        }
    } else {
        if(form_validation('cbo_company_name*cbo_issue_basis*txt_issue_date*cbo_sub_process','Company Name*Issue Basis*Issue Date*Sub-Process') == false) {
            return;
        }
    }

    // Check if any items are selected
    var total_row = $('#tbl_list_search tbody tr').length;
    if(total_row < 1) {
        alert("Please add at least one item");
        return;
    }

    // Validate issue quantities
    var total_issue_qnty = 0;
    var issue_error = false;

    $("#tbl_list_search").find('tbody tr').each(function() {
        var issue_qnty = $(this).find('input[name="txt_reqn_qnty_edit[]"]').val() * 1;
        var current_stock = $(this).find('input[name="txt_current_stock[]"]').val() * 1;

        if(issue_qnty > current_stock) {
            alert("Issue quantity cannot exceed current stock");
            issue_error = true;
            return false;
        }

        total_issue_qnty += issue_qnty;
    });

    if(issue_error) return;

    if(total_issue_qnty <= 0) {
        alert("Total issue quantity must be greater than zero");
        return;
    }
}
```

### 4. Recipe Quantity Calculation
```javascript
function calculate_receipe_qty(i) {
    var cbo_dose_base = $("#cbo_dose_base_"+i).val();
    var txt_ratio = $("#txt_ratio_"+i).val();
    var txt_tot_liquor = $("#txt_tot_liquor").val();
    var txt_batch_weight = $("#txt_batch_weight").val();
    var txt_adj_per = $("#txt_adj_per_"+i).val();
    var cbo_adj_type = $("#cbo_adj_type_"+i).val();
    var recipe_qnty = 0;

    if(cbo_dose_base == 1) { // GPL (Gram per Liter)
        recipe_qnty = (txt_tot_liquor * txt_ratio) / 1000;
    }
    if(cbo_dose_base == 2) { // OWF (On Weight of Fabric)
        recipe_qnty = (txt_batch_weight * txt_ratio) / 100;
    }

    // Apply adjustment
    if(txt_adj_per != "" && txt_adj_per > 0) {
        if(cbo_adj_type == 1) { // Increase
            recipe_qnty = recipe_qnty + ((recipe_qnty * txt_adj_per) / 100);
        } else if(cbo_adj_type == 2) { // Decrease
            recipe_qnty = recipe_qnty - ((recipe_qnty * txt_adj_per) / 100);
        }
    }

    $("#txt_recipe_qnty_"+i).val(recipe_qnty.toFixed(4));
    $("#txt_reqn_qnty_"+i).val(recipe_qnty.toFixed(4));
    $("#txt_reqn_qnty_edit_"+i).val(recipe_qnty.toFixed(4));
}
```

### 5. Batch and Recipe Population
```javascript
function populate_batch_receipe_data(company, batch_id, recipe_id) {
    if(batch_id != "" && recipe_id != "") {
        var response = return_global_ajax_value(company+"**"+batch_id+"**"+recipe_id, 'populate_batch_receipe_data', '', 'requires/chemical_dyes_issue_controller');
        var response_data = response.split("**");

        if(response_data[0] != "") {
            $('#txt_batch_weight').val(response_data[0]);
            $('#txt_tot_liquor').val(response_data[1]);
            $('#txt_recipe_no').val(response_data[2]);
            $('#txt_recipe_id').val(recipe_id);
        }
    }
}
```

### 6. Sub-process Item Details Loading
```javascript
function fnc_item_details(sub_process_id, is_update) {
    var subId = '';
    var breakOut = true;

    $(".accordion_h").each(function() {
        var tid = $(this).attr('id');
        var sid = tid + "span";
        var id = tid + "id";
        $('#'+sid).html("+");

        subId = $('#'+id).html();
        if(is_update == "" && sub_process_id == subId) {
            breakOut = false;
            return false;
        }
    });

    if(breakOut == false) {
        alert("This Sub-Process Already Saved.");
        $('#cbo_sub_process').val(0);
        return;
    }

    $('#accordion_h'+sub_process_id+'span').html("-");
    var txt_recipe_id = $('#txt_recipe_id').val();
    var cbo_company_id = $('#cbo_company_name').val();
    var txt_batch_weight = $('#txt_batch_weight').val();
    var txt_tot_liquor = $('#txt_tot_liquor').val();
    var cbo_issue_basis = $('#cbo_issue_basis').val();
    var txt_req_id = $('#txt_req_id').val();
    var cbo_store_name = $("#cbo_store_name").val();
    var hidden_posted_account = $("#hidden_posted_account").val();

    $('#cbo_sub_process').val(sub_process_id);

    show_list_view(cbo_company_id+'**'+sub_process_id+"**"+txt_recipe_id+"**"+txt_batch_weight+"**"+txt_tot_liquor+"**"+cbo_issue_basis+"**"+is_update+"**"+txt_req_id+"**"+cbo_store_name+"**"+hidden_posted_account, 'item_details', 'list_container_recipe_items', 'requires/chemical_dyes_issue_controller', '');

    if(is_update != "") {
        set_button_status(1, permission, 'fnc_chemical_dyes_issue_entry',1,1);
    } else {
        set_button_status(0, permission, 'fnc_chemical_dyes_issue_entry',1,0);
    }
}
```

## Dropdown Options

### Receive Basis Options
```php
$receive_basis_arr = array(1=>"Work Order",2=>"PI",4=>"Independent",6=>"Opening Balance");
```

### Issue Basis Options
```php
$issue_basis = array(4=>"Independent",7=>"Requisition");
```

### Issue Purpose Options
```php
$general_issue_purpose = array(1=>"Bulk Production",2=>"Sample Production",3=>"R&D",4=>"Others",13=>"Machine Wash");
```

### Item Category Options (Chemical/Dyes)
```php
$item_category = array(
    5 => "Chemicals",
    6 => "Dyes",
    7 => "Auxiliary Chemicals"
);
```

### Dose Base Options
```php
$dose_base = array(1=>"GPL",2=>"OWF");
```

### Adjustment Type Options
```php
$increase_decrease = array(1=>"Increase",2=>"Decrease");
```

### Sub Process Options
```php
$dyeing_sub_process = array(
    1 => "Pre Treatment",
    2 => "Dyeing",
    3 => "Washing",
    4 => "Finishing",
    5 => "Enzyme",
    6 => "Others"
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

## Sample Data Examples

### Typical Chemical Dyes Receive Entry
```
MRR Number: CDR-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Receive Basis: Work Order
WO/PI: WO-2024-001
Receive Purpose: Loan
Loan Party: XYZ Chemicals Ltd.
Gate Entry No: GATE-001
Receive Date: 2024-01-20
Challan No: SUP-CH-001
Location: Factory-1
Store Name: Chemical Store
Supplier: Chemical Suppliers Ltd.
Currency: USD
Exchange Rate: 84.50
Pay Mode: Credit
Source: Non-EPZ
L/C No: LC-2024-001
Supplier Ref: SUP-REF-001
Remarks: Reactive dyes for bulk production

Chemical Details:
Item Category: Dyes
Item Group: Reactive Dyes
Item Description: Reactive Red HE7B
Product ID: 12345
Lot/Batch: LOT-DYE-001
UOM: KG
Global Stock: 100 KG

Quantity & Rate:
Receive Qty: 50 KG
Rate: $12.50/KG
ILE%: 2.5%
Amount: $640.63
Book Currency: ৳54,133.13
Balance Order Qty: 50 KG
Expire Date: 2026-01-20

Storage Location:
Room: 201
Rack: B-01
Shelf: 02
Bin/Box: 001
```

### Typical Chemical Dyes Issue Entry
```
Issue Number: CDI-24-001 (Auto-generated)
Company: ABC Garments Ltd.
Location: Factory-1
Issue Basis: Requisition
Req. No: REQ-2024-001
Batch No: BATCH-24-001
Issue Purpose: Bulk Production
Loan Party: N/A
Dyeing Source: In-house
Dyeing Company: ABC Garments Ltd.
Challan No: ISS-CH-001
Issue Date: 2024-01-25
Recipe No: RCP-2024-001
Order No: HM-PO-2024-001
Buyer Name: H&M
Style No: ST-001
Sub Process: Dyeing
Store Name: Chemical Store
Machine Name: Dyeing Machine-1

Recipe Details:
Batch Weight: 1000 KG
Total Liquor: 8000 Liters

Issue Items:
1. Item: Reactive Red HE7B
   Dose Base: OWF (On Weight of Fabric)
   Ratio: 2.5%
   Recipe Qnty: 25.00 KG
   Adjust Percent: 5%
   Adjust Type: Increase
   Required Qnty: 26.25 KG
   Issue Qnty: 26.25 KG

2. Item: Salt (Sodium Chloride)
   Dose Base: GPL (Gram per Liter)
   Ratio: 50 g/L
   Recipe Qnty: 400.00 KG
   Adjust Percent: 0%
   Required Qnty: 400.00 KG
   Issue Qnty: 400.00 KG

3. Item: Soda Ash
   Dose Base: OWF
   Ratio: 15%
   Recipe Qnty: 150.00 KG
   Adjust Percent: 0%
   Required Qnty: 150.00 KG
   Issue Qnty: 150.00 KG

Total Issue Value: $7,890.00
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/ChemicalDyesReceive.php
class ChemicalDyesReceive extends Model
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

    // Scope for chemical/dyes receives
    public function scopeChemicalDyes($query) {
        return $query->whereIn('item_category', [5, 6, 7])
                    ->where('entry_form', 4);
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
                $model->entry_form = 4; // Chemical Dyes Receive
            }
        });
    }

    public static function generateMrrNumber($companyId) {
        $company = Company::find($companyId);
        $prefix = 'CDR-' . date('y');

        $lastReceive = static::where('company_id', $companyId)
            ->where('entry_form', 4)
            ->whereYear('created_at', date('Y'))
            ->orderBy('recv_number_prefix_num', 'desc')
            ->first();

        $nextNum = $lastReceive ? $lastReceive->recv_number_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/ChemicalDyesIssue.php
class ChemicalDyesIssue extends Model
{
    protected $table = 'inv_issue_master';

    protected $fillable = [
        'issue_number', 'company_id', 'issue_basis', 'issue_purpose',
        'issue_date', 'req_no', 'req_id', 'batch_no', 'batch_id',
        'recipe_id', 'challan_no', 'store_id', 'knit_dye_source',
        'knit_dye_company', 'location_id', 'loan_party', 'machine_id', 'remarks'
    ];

    protected $casts = [
        'issue_date' => 'date',
    ];

    // Scope for chemical/dyes issues
    public function scopeChemicalDyes($query) {
        return $query->whereIn('item_category', [5, 6, 7])
                    ->where('entry_form', 5);
    }

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function batch() {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function recipe() {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }

    public function transactions() {
        return $this->hasMany(InventoryTransaction::class, 'mst_id');
    }

    public function issueDetails() {
        return $this->hasMany(ChemicalDyesIssueDetail::class, 'mst_id');
    }

    // Auto-generate issue number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->issue_number)) {
                $model->issue_number = static::generateIssueNumber($model->company_id);
                $model->entry_form = 5; // Chemical Dyes Issue
            }
        });
    }

    public static function generateIssueNumber($companyId) {
        $prefix = 'CDI-' . date('y');

        $lastIssue = static::where('company_id', $companyId)
            ->where('entry_form', 5)
            ->whereYear('created_at', date('Y'))
            ->orderBy('issue_number_prefix_num', 'desc')
            ->first();

        $nextNum = $lastIssue ? $lastIssue->issue_number_prefix_num + 1 : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

// app/Models/ChemicalDyesIssueDetail.php
class ChemicalDyesIssueDetail extends Model
{
    protected $table = 'dyes_chem_issue_dtls';

    protected $fillable = [
        'mst_id', 'trans_id', 'requ_no', 'batch_id', 'recipe_id',
        'requisition_basis', 'sub_process', 'product_id', 'item_category',
        'dose_base', 'ratio', 'recipe_qnty', 'adjust_percent', 'adjust_type',
        'required_qnty', 'req_qny_edit'
    ];

    protected $casts = [
        'ratio' => 'decimal:4',
        'recipe_qnty' => 'decimal:4',
        'adjust_percent' => 'decimal:2',
        'required_qnty' => 'decimal:4',
        'req_qny_edit' => 'decimal:4',
    ];

    // Relationships
    public function master() {
        return $this->belongsTo(ChemicalDyesIssue::class, 'mst_id');
    }

    public function transaction() {
        return $this->belongsTo(InventoryTransaction::class, 'trans_id');
    }

    public function batch() {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function recipe() {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }

    public function product() {
        return $this->belongsTo(ChemicalProduct::class, 'product_id');
    }

    // Calculate recipe quantity based on dose base
    public function calculateRecipeQuantity($batchWeight, $totalLiquor) {
        $recipeQty = 0;

        if ($this->dose_base == 1) { // GPL (Gram per Liter)
            $recipeQty = ($totalLiquor * $this->ratio) / 1000;
        } elseif ($this->dose_base == 2) { // OWF (On Weight of Fabric)
            $recipeQty = ($batchWeight * $this->ratio) / 100;
        }

        // Apply adjustment
        if ($this->adjust_percent > 0) {
            if ($this->adjust_type == 1) { // Increase
                $recipeQty = $recipeQty + (($recipeQty * $this->adjust_percent) / 100);
            } elseif ($this->adjust_type == 2) { // Decrease
                $recipeQty = $recipeQty - (($recipeQty * $this->adjust_percent) / 100);
            }
        }

        return round($recipeQty, 4);
    }
}

// app/Models/Recipe.php
class Recipe extends Model
{
    protected $table = 'pro_recipe_entry_mst';

    protected $fillable = [
        'recipe_no', 'recipe_date', 'company_id', 'location_id',
        'recipe_description', 'batch_id', 'method', 'recipe_for',
        'style_or_order', 'booking_id', 'total_liquor', 'batch_ratio',
        'liquor_ratio', 'remarks', 'buyer_id', 'color_id', 'color_range',
        'labdip_no', 'copy_from'
    ];

    protected $casts = [
        'recipe_date' => 'date',
        'total_liquor' => 'decimal:4',
        'batch_ratio' => 'decimal:4',
        'liquor_ratio' => 'decimal:4',
    ];

    // Relationships
    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function batch() {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function buyer() {
        return $this->belongsTo(Buyer::class, 'buyer_id');
    }

    public function color() {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function recipeDetails() {
        return $this->hasMany(RecipeDetail::class, 'mst_id');
    }

    public function issueDetails() {
        return $this->hasMany(ChemicalDyesIssueDetail::class, 'recipe_id');
    }

    // Auto-generate recipe number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->recipe_no)) {
                $model->recipe_no = static::generateRecipeNumber($model->company_id);
            }
        });
    }

    public static function generateRecipeNumber($companyId) {
        $prefix = 'RCP-' . date('y');

        $lastRecipe = static::where('company_id', $companyId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('id', 'desc')
            ->first();

        $nextNum = $lastRecipe ? (intval(substr($lastRecipe->recipe_no, -4)) + 1) : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
```

This completes the comprehensive Chemical Dyes documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for chemical and dyes inventory management with recipe integration.

This completes the second part of the comprehensive Chemical Dyes documentation. The documentation includes database schema, business logic examples, and dropdown options needed for Laravel migration.
