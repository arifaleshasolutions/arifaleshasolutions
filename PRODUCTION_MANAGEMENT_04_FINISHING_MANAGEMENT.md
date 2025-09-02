# Production Management Module - Finishing Management Sub-module

## Overview
The Finishing Management module handles all finishing operations from iron entry to final packing and shipment. It consists of four main components: Iron Entry, Finishing Entry, Poly Entry, and Packing & Finishing. This system manages washing processes, ironing operations, quality control, final inspection, packing procedures, and shipment preparation.

## Iron Entry Form Structure

### Master Form: `iron_entry_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from iron_entry.php
form_validation('cbo_company_name*txt_order_no*cbo_iron_company*txt_iron_date*txt_iron_qty','Company Name*Order No*Iron Company*Iron Date*Iron Quantity')
```

#### Complete Iron Entry Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads location/floor | Company selection |
| **Order Number** | `txt_order_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Order selection |
| **Order ID** | `hidden_po_break_down_id` | text_boxes | **Yes** | - | hidden | Order ID reference |
| **Garments Item** | `cbo_item_name` | dropdown | **Yes** | - | onChange loads country | Garment item selection |
| **Country** | `cbo_country_name` | dropdown | **Yes** | - | onChange loads data | Country selection |
| **Buyer Name** | `txt_buyer_name` | text_boxes | No | - | readonly | Buyer name (auto-populated) |
| **Style Ref** | `txt_style_no` | text_boxes | No | - | readonly | Style reference (auto-populated) |
| **Job Number** | `txt_job_no` | text_boxes | No | - | readonly | Job number (auto-populated) |
| **Shipment Date** | `txt_shipment_date` | text_boxes | No | - | readonly | Shipment date (auto-populated) |
| **Order Quantity** | `txt_order_qty` | text_boxes_numeric | No | - | readonly | Order quantity (auto-populated) |
| **Source** | `cbo_source` | dropdown | **Yes** | - | onChange loads iron company | Production source |
| **Iron Company** | `cbo_iron_company` | dropdown | **Yes** | - | onChange loads location | Iron company |
| **Location** | `cbo_location` | dropdown | No | - | onChange loads floor | Location selection |
| **Floor** | `cbo_floor` | dropdown | No | - | - | Floor selection |
| **Iron Date** | `txt_iron_date` | datepicker | **Yes** | - | - | Iron date |
| **Reporting Hour** | `txt_reporting_hour` | dropdown | **Yes** | - | - | Reporting hour |
| **Challan No** | `txt_challan` | text_boxes | No | - | - | Challan number |
| **Iron Quantity** | `txt_iron_qty` | text_boxes_numeric | **Yes** | - | onKeyUp="fn_total()" | Iron quantity |
| **Re-Iron Quantity** | `txt_re_iron_qty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Re-iron quantity |
| **Sewing Input** | `txt_sewing_input_qty` | text_boxes_numeric | No | - | readonly | Sewing input quantity |
| **Cumulative Iron** | `txt_cumul_iron_qty` | text_boxes_numeric | No | - | readonly | Cumulative iron quantity |
| **Yet to Iron** | `txt_yet_to_iron` | text_boxes_numeric | No | - | readonly | Yet to iron quantity |
| **Remarks** | `txt_remark` | text_boxes | No | - | - | General remarks |

## Finishing Entry Form Structure

### Master Form: `finishing_entry_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from finishing_entry.php line 99
form_validation('cbo_company_name*txt_order_no*cbo_finish_company*txt_finishing_date*txt_finishing_qty','Company Name*Order No*Finishing Company*Finishing Date*Finishing Quantity')
```

#### Complete Finishing Entry Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | - | onChange loads location/floor | Company selection |
| **Order Number** | `txt_order_no` | text_boxes | **Yes** | - | readonly, onDblClick popup | Order selection |
| **Order ID** | `hidden_po_break_down_id` | text_boxes | **Yes** | - | hidden | Order ID reference |
| **Garments Item** | `cbo_item_name` | dropdown | **Yes** | - | onChange loads country | Garment item selection |
| **Country** | `cbo_country_name` | dropdown | **Yes** | - | onChange loads data | Country selection |
| **Buyer Name** | `cbo_buyer_name` | dropdown | No | - | readonly | Buyer name (auto-populated) |
| **Style Ref** | `txt_style_no` | text_boxes | No | - | readonly | Style reference (auto-populated) |
| **Order Quantity** | `txt_order_qty` | text_boxes_numeric | No | - | readonly | Order quantity (auto-populated) |
| **Source** | `cbo_source` | dropdown | **Yes** | - | onChange loads finish company | Production source |
| **Finishing Company** | `cbo_finish_company` | dropdown | **Yes** | - | onChange loads location | Finishing company |
| **Location** | `cbo_location` | dropdown | No | - | onChange loads floor | Location selection |
| **Floor** | `cbo_floor` | dropdown | No | - | - | Floor selection |
| **Finishing Date** | `txt_finishing_date` | datepicker | **Yes** | - | - | Finishing date |
| **Reporting Hour** | `txt_reporting_hour` | dropdown | **Yes** | - | onBlur="fn_hour_check()" | Reporting hour |
| **Challan No** | `txt_challan` | text_boxes | No | - | - | Challan number |
| **Finishing Quantity** | `txt_finishing_qty` | text_boxes_numeric | **Yes** | - | onKeyUp="fn_total()" | Finishing quantity |
| **Carton Quantity** | `txt_carton_qty` | text_boxes_numeric | No | - | - | Carton quantity |
| **Alter Quantity** | `txt_alter_qnty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Alter quantity |
| **Spot Quantity** | `txt_spot_qnty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Spot quantity |
| **Reject Quantity** | `txt_reject_qnty` | text_boxes_numeric | No | - | onKeyUp="fn_total()" | Reject quantity |
| **Finish Input** | `txt_finish_input_qty` | text_boxes_numeric | No | - | readonly | Finish input quantity |
| **Cumulative Finish** | `txt_cumul_finish_qty` | text_boxes_numeric | No | - | readonly | Cumulative finish quantity |
| **Yet to Finish** | `txt_yet_to_finish` | text_boxes_numeric | No | - | readonly | Yet to finish quantity |
| **Remarks** | `txt_remark` | text_boxes | No | - | - | General remarks |

### Quality Control Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Defect Type ID** | `defect_type_id` | text_boxes | Hidden defect type reference |
| **All Defect ID** | `all_defect_id` | text_boxes | Hidden all defect reference |
| **Save Data** | `save_data` | text_boxes | Hidden save data |
| **Save Data Spot** | `save_dataSpot` | text_boxes | Hidden spot save data |
| **All Spot Defect ID** | `allSpot_defect_id` | text_boxes | Hidden spot defect reference |
| **Defect Spot Type ID** | `defectSpot_type_id` | text_boxes | Hidden spot defect type reference |

## Poly Entry Form Structure

### Master Form: `poly_entry_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for poly entry
var required_fields = "cbo_company_name*txt_order_no*cbo_poly_company*txt_poly_date*txt_poly_qty";
```

#### Complete Poly Entry Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | Company selection |
| **Order Number** | `txt_order_no` | text_boxes | **Yes** | Order selection (popup) |
| **Order ID** | `hidden_po_break_down_id` | text_boxes | **Yes** | Hidden order ID |
| **Garments Item** | `cbo_item_name` | dropdown | **Yes** | Garment item selection |
| **Country** | `cbo_country_name` | dropdown | **Yes** | Country selection |
| **Buyer Name** | `txt_buyer_name` | text_boxes | No | Buyer name (readonly) |
| **Style Ref** | `txt_style_no` | text_boxes | No | Style reference (readonly) |
| **Job Number** | `txt_job_no` | text_boxes | No | Job number (readonly) |
| **Order Quantity** | `txt_order_qty` | text_boxes_numeric | No | Order quantity (readonly) |
| **Source** | `cbo_source` | dropdown | **Yes** | Production source |
| **Poly Company** | `cbo_poly_company` | dropdown | **Yes** | Poly company |
| **Location** | `cbo_location` | dropdown | No | Location selection |
| **Floor** | `cbo_floor` | dropdown | No | Floor selection |
| **Poly Date** | `txt_poly_date` | datepicker | **Yes** | Poly date |
| **Reporting Hour** | `txt_reporting_hour` | dropdown | **Yes** | Reporting hour |
| **Challan No** | `txt_challan` | text_boxes | No | Challan number |
| **Poly Quantity** | `txt_poly_qty` | text_boxes_numeric | **Yes** | Poly quantity |
| **Reject Quantity** | `txt_reject_qnty` | text_boxes_numeric | No | Reject quantity |
| **Finishing Input** | `txt_finishing_input_qty` | text_boxes_numeric | No | Finishing input (readonly) |
| **Cumulative Poly** | `txt_cumul_poly_qty` | text_boxes_numeric | No | Cumulative poly (readonly) |
| **Yet to Poly** | `txt_yet_to_poly` | text_boxes_numeric | No | Yet to poly (readonly) |
| **Remarks** | `txt_remark` | text_boxes | No | General remarks |

## Packing & Finishing Form Structure

### Master Form: `packing_finishing_1`

#### Required Fields (Must Entry)
```javascript
// Key validation fields for packing finishing
var required_fields = "cbo_company_name*txt_order_no*cbo_packing_company*txt_packing_date*txt_packing_qty";
```

#### Complete Packing & Finishing Form Field Specifications

| Field Name | HTML ID | Type | Required | Description |
|------------|---------|------|----------|-------------|
| **Company Name** | `cbo_company_name` | dropdown | **Yes** | Company selection |
| **Order Number** | `txt_order_no` | text_boxes | **Yes** | Order selection (popup) |
| **Order ID** | `hidden_po_break_down_id` | text_boxes | **Yes** | Hidden order ID |
| **Garments Item** | `cbo_item_name` | dropdown | **Yes** | Garment item selection |
| **Country** | `cbo_country_name` | dropdown | **Yes** | Country selection |
| **Buyer Name** | `cbo_buyer_name` | dropdown | No | Buyer name (readonly) |
| **Style Ref** | `txt_style_no` | text_boxes | No | Style reference (readonly) |
| **Order Quantity** | `txt_order_qty` | text_boxes_numeric | No | Order quantity (readonly) |
| **Source** | `cbo_source` | dropdown | **Yes** | Production source |
| **Packing Company** | `cbo_packing_company` | dropdown | **Yes** | Packing company |
| **Location** | `cbo_location` | dropdown | No | Location selection |
| **Floor** | `cbo_floor` | dropdown | No | Floor selection |
| **Packing Date** | `txt_packing_date` | datepicker | **Yes** | Packing date |
| **Reporting Hour** | `txt_reporting_hour` | dropdown | **Yes** | Reporting hour |
| **Challan No** | `txt_challan` | text_boxes | No | Challan number |
| **Packing Quantity** | `txt_packing_qty` | text_boxes_numeric | **Yes** | Packing quantity |
| **Carton Quantity** | `txt_carton_qty` | text_boxes_numeric | No | Carton quantity |
| **Reject Quantity** | `txt_reject_qnty` | text_boxes_numeric | No | Reject quantity |
| **Poly Input** | `txt_poly_input_qty` | text_boxes_numeric | No | Poly input (readonly) |
| **Cumulative Packing** | `txt_cumul_packing_qty` | text_boxes_numeric | No | Cumulative packing (readonly) |
| **Yet to Packing** | `txt_yet_to_packing` | text_boxes_numeric | No | Yet to packing (readonly) |
| **Remarks** | `txt_remark` | text_boxes | No | General remarks |

### Carton Details Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Carton From** | `txt_carton_from` | text_boxes_numeric | Carton range start |
| **Carton To** | `txt_carton_to` | text_boxes_numeric | Carton range end |
| **PCS per Carton** | `txt_pcs_per_carton` | text_boxes_numeric | Pieces per carton |

## Database Schema

### Primary Table: `pro_garments_production_mst` (Production Master - Extended for Finishing)

```sql
-- The same table structure as sewing but with different production_type values:
-- 7 = Iron Entry
-- 8 = Finishing Entry
-- 11 = Poly Entry
-- 8 = Packing & Finishing (same as finishing but different process)

-- Additional fields specific to finishing operations:
ALTER TABLE pro_garments_production_mst ADD COLUMN carton_qty DECIMAL(12,4) DEFAULT 0;
ALTER TABLE pro_garments_production_mst ADD COLUMN re_iron_qty DECIMAL(12,4) DEFAULT 0;
ALTER TABLE pro_garments_production_mst ADD COLUMN carton_from INT DEFAULT 0;
ALTER TABLE pro_garments_production_mst ADD COLUMN carton_to INT DEFAULT 0;
ALTER TABLE pro_garments_production_mst ADD COLUMN pcs_per_carton DECIMAL(12,4) DEFAULT 0;
```

### Carton Details Table: `pro_garments_production_carton_dtls`

```sql
CREATE TABLE pro_garments_production_carton_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    carton_no VARCHAR(100) NOT NULL,
    carton_from INT NOT NULL,
    carton_to INT NOT NULL,
    pcs_per_carton DECIMAL(12,4) NOT NULL,
    total_pcs DECIMAL(12,4) NOT NULL,
    carton_weight DECIMAL(10,2),
    carton_size VARCHAR(100),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (mst_id) REFERENCES pro_garments_production_mst(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_carton_no (carton_no)
);
```

### Washing Process Table: `pro_garments_wash_dtls`

```sql
CREATE TABLE pro_garments_wash_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    wash_type INT NOT NULL, -- 1=Enzyme, 2=Acid, 3=Stone, 4=Bleach
    wash_process VARCHAR(200),
    wash_time DECIMAL(5,2), -- in hours
    wash_temperature DECIMAL(5,2), -- in celsius
    chemical_used VARCHAR(500),
    wash_result VARCHAR(200),
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (mst_id) REFERENCES pro_garments_production_mst(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_wash_type (wash_type)
);
```

### Quality Inspection Table: `pro_garments_qc_mst`

```sql
CREATE TABLE pro_garments_qc_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    qc_no VARCHAR(100) NOT NULL UNIQUE,
    production_mst_id INT NOT NULL,
    po_break_down_id INT NOT NULL,
    item_number_id INT NOT NULL,
    country_id INT NOT NULL,
    qc_date DATE NOT NULL,
    qc_by VARCHAR(100),
    total_checked DECIMAL(12,4) NOT NULL,
    total_passed DECIMAL(12,4) NOT NULL,
    total_rejected DECIMAL(12,4) NOT NULL,
    qc_status INT DEFAULT 1, -- 1=Pending, 2=Approved, 3=Rejected
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (production_mst_id) REFERENCES pro_garments_production_mst(id),
    FOREIGN KEY (po_break_down_id) REFERENCES wo_po_break_down(id),
    FOREIGN KEY (item_number_id) REFERENCES lib_garments_item(id),
    FOREIGN KEY (country_id) REFERENCES lib_country(id),
    UNIQUE KEY unique_qc_no (qc_no),
    INDEX idx_production_mst (production_mst_id),
    INDEX idx_qc_date (qc_date)
);
```

### Quality Inspection Details Table: `pro_garments_qc_dtls`

```sql
CREATE TABLE pro_garments_qc_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mst_id INT NOT NULL,
    defect_type_id INT NOT NULL,
    defect_point_id INT NOT NULL,
    defect_qty DECIMAL(12,4) NOT NULL,
    severity_level INT DEFAULT 1, -- 1=Minor, 2=Major, 3=Critical
    action_taken VARCHAR(200),
    remarks VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,

    FOREIGN KEY (mst_id) REFERENCES pro_garments_qc_mst(id),
    FOREIGN KEY (defect_type_id) REFERENCES lib_defect_name(id),
    FOREIGN KEY (defect_point_id) REFERENCES lib_defect_name(id),
    INDEX idx_mst_id (mst_id),
    INDEX idx_defect_type (defect_type_id)
);
```

## Business Logic Examples

### 1. Iron Entry Validation
```javascript
function fnc_iron_entry(operation) {
    if(operation == 2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*txt_order_no*cbo_iron_company*txt_iron_date*txt_iron_qty','Company Name*Order No*Iron Company*Iron Date*Iron Quantity') == false) {
        return;
    }

    var current_date = '<? echo date("d-m-Y"); ?>';
    if(date_compare($('#txt_iron_date').val(), current_date) == false) {
        alert("Iron Date Can not Be Greater Than Current Date");
        return;
    }

    // Validate iron quantity
    var iron_qty = $('#txt_iron_qty').val() * 1;
    var yet_to_iron = $('#txt_yet_to_iron').val() * 1;

    if(iron_qty > yet_to_iron) {
        alert("Iron quantity cannot exceed yet to iron quantity");
        return;
    }

    if(iron_qty <= 0) {
        alert("Iron quantity must be greater than zero");
        return;
    }

    // Validate re-iron quantity
    var re_iron_qty = $('#txt_re_iron_qty').val() * 1;
    if(re_iron_qty > iron_qty) {
        alert("Re-iron quantity cannot exceed iron quantity");
        return;
    }
}
```

### 2. Finishing Entry Validation
```javascript
function fnc_finishing_entry(operation) {
    if(operation == 2) {
        alert("Delete Restricted");
        return;
    }

    if(form_validation('cbo_company_name*txt_order_no*cbo_finish_company*txt_finishing_date*txt_finishing_qty','Company Name*Order No*Finishing Company*Finishing Date*Finishing Quantity') == false) {
        return;
    }

    // Validate finishing quantity against iron output
    var finishing_qty = $('#txt_finishing_qty').val() * 1;
    var finish_input_qty = $('#txt_finish_input_qty').val() * 1;
    var yet_to_finish = $('#txt_yet_to_finish').val() * 1;

    if(finishing_qty > yet_to_finish) {
        alert("Finishing quantity cannot exceed yet to finish quantity");
        return;
    }

    if(finishing_qty <= 0) {
        alert("Finishing quantity must be greater than zero");
        return;
    }

    // Validate total quantities
    var alter_qnty = $('#txt_alter_qnty').val() * 1;
    var spot_qnty = $('#txt_spot_qnty').val() * 1;
    var reject_qnty = $('#txt_reject_qnty').val() * 1;

    // Check if defect data is required
    if(reject_qnty > 0 || alter_qnty > 0 || spot_qnty > 0) {
        var defect_data = $('#save_data').val();
        if(defect_data == '') {
            alert("Please enter defect details for reject/alter/spot quantities");
            return;
        }
    }

    // Validate carton quantity
    var carton_qty = $('#txt_carton_qty').val() * 1;
    if(carton_qty > 0 && carton_qty > finishing_qty) {
        alert("Carton quantity cannot exceed finishing quantity");
        return;
    }
}
```

### 3. Hour Validation Function
```javascript
function fn_hour_check(val) {
    if(val * 1 > 12) {
        alert("You Cross 12!! This is 12 Hours.");
        $("#txt_reporting_hour").val('');
    }
}
```

### 4. Carton Calculation
```javascript
function calculate_carton_details() {
    var packing_qty = $('#txt_packing_qty').val() * 1;
    var pcs_per_carton = $('#txt_pcs_per_carton').val() * 1;

    if(pcs_per_carton > 0) {
        var total_cartons = Math.ceil(packing_qty / pcs_per_carton);
        $('#txt_carton_qty').val(total_cartons);

        // Calculate carton range
        var carton_from = $('#txt_carton_from').val() * 1;
        if(carton_from > 0) {
            var carton_to = carton_from + total_cartons - 1;
            $('#txt_carton_to').val(carton_to);
        }
    }
}

function generate_carton_list() {
    var carton_from = $('#txt_carton_from').val() * 1;
    var carton_to = $('#txt_carton_to').val() * 1;
    var pcs_per_carton = $('#txt_pcs_per_carton').val() * 1;
    var packing_qty = $('#txt_packing_qty').val() * 1;

    var carton_list = '';
    var remaining_qty = packing_qty;

    for(var i = carton_from; i <= carton_to; i++) {
        var carton_pcs = Math.min(pcs_per_carton, remaining_qty);

        carton_list += '<tr>';
        carton_list += '<td>' + i + '</td>';
        carton_list += '<td>' + carton_pcs + '</td>';
        carton_list += '<td><input type="text" name="txtcartonweight[]" class="text_boxes_numeric" style="width:80px" /></td>';
        carton_list += '<td><input type="text" name="txtcartonsize[]" class="text_boxes" style="width:100px" /></td>';
        carton_list += '</tr>';

        remaining_qty -= carton_pcs;
        if(remaining_qty <= 0) break;
    }

    $('#carton_list_view').html(carton_list);
}
```

### 5. Quality Control Functions
```javascript
function add_qc_defect_row() {
    var row_num = $('#qc_defect_table tbody tr').length + 1;

    var html = '<tr id="qcdefectrow_' + row_num + '">';
    html += '<td>' + row_num + '</td>';
    html += '<td><select name="cboqcdefecttype[]" id="cboqcdefecttype_' + row_num + '" class="combo_boxes" style="width:120px" onChange="load_qc_defect_point(' + row_num + ')">';
    html += '<option value="0">Select</option>';
    // Add QC defect type options
    html += '</select></td>';
    html += '<td><select name="cboqcdefectpoint[]" id="cboqcdefectpoint_' + row_num + '" class="combo_boxes" style="width:120px">';
    html += '<option value="0">Select</option>';
    html += '</select></td>';
    html += '<td><select name="cboseverity[]" id="cboseverity_' + row_num + '" class="combo_boxes" style="width:80px">';
    html += '<option value="1">Minor</option>';
    html += '<option value="2">Major</option>';
    html += '<option value="3">Critical</option>';
    html += '</select></td>';
    html += '<td><input type="text" name="txtqcdefectqty[]" id="txtqcdefectqty_' + row_num + '" class="text_boxes_numeric" style="width:80px" onKeyUp="calculate_total_qc_defect()" /></td>';
    html += '<td><input type="text" name="txtaction[]" id="txtaction_' + row_num + '" class="text_boxes" style="width:100px" /></td>';
    html += '<td><input type="button" id="decreaseqcdefect_' + row_num + '" name="decreaseqcdefect[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(' + row_num + ');" /></td>';
    html += '</tr>';

    $('#qc_defect_table tbody').append(html);
}

function calculate_total_qc_defect() {
    var total_defect = 0;
    var critical_defects = 0;
    var major_defects = 0;
    var minor_defects = 0;
    var row_num = $('#qc_defect_table tbody tr').length;

    for(var i = 1; i <= row_num; i++) {
        var defect_qty = $('#txtqcdefectqty_' + i).val() * 1;
        var severity = $('#cboseverity_' + i).val() * 1;

        total_defect += defect_qty;

        if(severity == 3) critical_defects += defect_qty;
        else if(severity == 2) major_defects += defect_qty;
        else minor_defects += defect_qty;
    }

    $('#txt_total_qc_defect').val(total_defect);
    $('#txt_critical_defects').val(critical_defects);
    $('#txt_major_defects').val(major_defects);
    $('#txt_minor_defects').val(minor_defects);

    // Calculate quality rate
    var total_checked = $('#txt_total_checked').val() * 1;
    if(total_checked > 0) {
        var quality_rate = ((total_checked - total_defect) / total_checked) * 100;
        $('#txt_quality_rate').val(quality_rate.toFixed(2));
    }
}
```

### 6. Washing Process Functions
```javascript
function add_wash_process_row() {
    var row_num = $('#wash_process_table tbody tr').length + 1;

    var html = '<tr id="washrow_' + row_num + '">';
    html += '<td>' + row_num + '</td>';
    html += '<td><select name="cbowashtype[]" id="cbowashtype_' + row_num + '" class="combo_boxes" style="width:100px">';
    html += '<option value="1">Enzyme</option>';
    html += '<option value="2">Acid</option>';
    html += '<option value="3">Stone</option>';
    html += '<option value="4">Bleach</option>';
    html += '</select></td>';
    html += '<td><input type="text" name="txtwashprocess[]" id="txtwashprocess_' + row_num + '" class="text_boxes" style="width:150px" /></td>';
    html += '<td><input type="text" name="txtwashtime[]" id="txtwashtime_' + row_num + '" class="text_boxes_numeric" style="width:60px" /></td>';
    html += '<td><input type="text" name="txtwashtemp[]" id="txtwashtemp_' + row_num + '" class="text_boxes_numeric" style="width:60px" /></td>';
    html += '<td><input type="text" name="txtchemical[]" id="txtchemical_' + row_num + '" class="text_boxes" style="width:200px" /></td>';
    html += '<td><input type="text" name="txtwashresult[]" id="txtwashresult_' + row_num + '" class="text_boxes" style="width:100px" /></td>';
    html += '<td><input type="button" id="decreasewash_' + row_num + '" name="decreasewash[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(' + row_num + ');" /></td>';
    html += '</tr>';

    $('#wash_process_table tbody').append(html);
}
```

## Dropdown Options

### Production Type Options (Finishing)
```php
$finishing_production_type = array(
    7 => "Iron Entry",
    8 => "Finishing Entry",
    11 => "Poly Entry",
    8 => "Packing and Finishing" // Same as finishing but different process
);
```

### Wash Type Options
```php
$wash_type = array(
    1 => "Enzyme Wash",
    2 => "Acid Wash",
    3 => "Stone Wash",
    4 => "Bleach Wash",
    5 => "Normal Wash",
    6 => "Caustic Wash"
);
```

### Finishing Defect Type Options
```php
$finishing_defect_type = array(
    1 => "Fabric Defect",
    2 => "Sewing Defect",
    3 => "Measurement Defect",
    4 => "Wash Defect",
    5 => "Iron Defect",
    6 => "Packing Defect"
);
```

### Finishing Defect Points
```php
$finishing_defect_point = array(
    1 => "Shiny Mark",
    2 => "Press Mark",
    3 => "Burn Mark",
    4 => "Iron Stain",
    5 => "Crease Mark",
    6 => "Uneven Press",
    7 => "Incomplete Press",
    8 => "Over Press",
    9 => "Under Press",
    10 => "Dirty Spot",
    11 => "Oil Spot",
    12 => "Water Spot",
    13 => "Chemical Stain",
    14 => "Color Bleeding",
    15 => "Shade Variation",
    16 => "Pilling",
    17 => "Shrinkage",
    18 => "Distortion",
    19 => "Poor Finishing",
    20 => "Incomplete Finishing",
    21 => "Wrong Folding",
    22 => "Poor Packing",
    23 => "Carton Damage",
    24 => "Label Missing",
    25 => "Label Wrong",
    26 => "Size Label Wrong",
    27 => "Care Label Wrong",
    28 => "Poly Bag Damage",
    29 => "Hanger Missing",
    30 => "Button Missing",
    31 => "Thread Loose",
    32 => "Seam Puckering"
);
```

### QC Status Options
```php
$qc_status = array(
    1 => "Pending",
    2 => "Approved",
    3 => "Rejected",
    4 => "Re-check Required"
);
```

### Severity Level Options
```php
$severity_level = array(
    1 => "Minor",
    2 => "Major",
    3 => "Critical"
);
```

## Sample Data Examples

### Typical Iron Entry
```
Company Name: ABC Garments Ltd.
Order Number: HM-PO-2024-001
Order ID: 12345
Garments Item: T-Shirt
Country: Bangladesh
Buyer Name: H&M
Style Ref: ST-001
Job Number: HM-JOB-001
Shipment Date: 2024-03-15
Order Quantity: 5000 pcs
Source: In-house
Iron Company: ABC Garments Ltd.
Location: Factory-1
Floor: Finishing Floor
Iron Date: 2024-01-26
Reporting Hour: 16:00
Challan No: IRN-001
Iron Quantity: 450 pcs
Re-Iron Quantity: 25 pcs
Sewing Input: 500 pcs
Cumulative Iron: 1400 pcs
Yet to Iron: 100 pcs
Remarks: Daily iron production completed

Iron Performance:
Total Input: 500 pcs
Good Iron: 450 pcs
Re-Iron Required: 25 pcs
Rejected: 25 pcs
Iron Efficiency: 90%
```

### Typical Finishing Entry
```
Company Name: ABC Garments Ltd.
Order Number: HM-PO-2024-001
Order ID: 12345
Garments Item: T-Shirt
Country: Bangladesh
Buyer Name: H&M
Style Ref: ST-001
Order Quantity: 5000 pcs
Source: In-house
Finishing Company: ABC Garments Ltd.
Location: Factory-1
Floor: Finishing Floor
Finishing Date: 2024-01-26
Reporting Hour: 17:00
Challan No: FIN-001
Finishing Quantity: 420 pcs
Carton Quantity: 21 cartons
Alter Quantity: 15 pcs
Spot Quantity: 5 pcs
Reject Quantity: 10 pcs
Finish Input: 450 pcs
Cumulative Finish: 1350 pcs
Yet to Finish: 50 pcs
Remarks: Final finishing completed

Quality Details:
Total Processed: 450 pcs
Good Finishing: 420 pcs
Defective: 30 pcs
Quality Rate: 93.33%

Defect Breakdown:
1. Shiny Mark: 5 pcs (Minor)
2. Press Mark: 3 pcs (Minor)
3. Iron Stain: 2 pcs (Major)
4. Crease Mark: 5 pcs (Minor)
Total Defects: 15 pcs

Carton Details:
Carton Range: 001-021
PCS per Carton: 20
Total Cartons: 21
Last Carton PCS: 20
```

### Typical Packing & Finishing Entry
```
Company Name: ABC Garments Ltd.
Order Number: HM-PO-2024-001
Order ID: 12345
Garments Item: T-Shirt
Country: Bangladesh
Buyer Name: H&M
Style Ref: ST-001
Order Quantity: 5000 pcs
Source: In-house
Packing Company: ABC Garments Ltd.
Location: Factory-1
Floor: Packing Floor
Packing Date: 2024-01-27
Reporting Hour: 18:00
Challan No: PACK-001
Packing Quantity: 400 pcs
Carton Quantity: 20 cartons
Reject Quantity: 5 pcs
Poly Input: 420 pcs
Cumulative Packing: 1300 pcs
Yet to Packing: 20 pcs
Remarks: Ready for shipment

Carton Details:
Carton From: 001
Carton To: 020
PCS per Carton: 20
Total Cartons: 20

Carton List:
Carton 001: 20 pcs, Weight: 2.5 KG, Size: 40x30x25 cm
Carton 002: 20 pcs, Weight: 2.5 KG, Size: 40x30x25 cm
...
Carton 020: 20 pcs, Weight: 2.5 KG, Size: 40x30x25 cm

Shipment Ready: 400 pcs in 20 cartons
Total Weight: 50 KG
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/FinishingProduction.php
class FinishingProduction extends Model
{
    protected $table = 'pro_garments_production_mst';

    protected $fillable = [
        'garments_nature', 'challan_no', 'po_break_down_id', 'item_number_id',
        'country_id', 'production_source', 'serving_company', 'location',
        'production_date', 'production_hour', 'production_quantity',
        'production_type', 'entry_break_down_type', 'break_down_type_rej',
        'supervisor', 'carton_qty', 'remarks', 'floor_id', 'alter_qnty',
        'reject_qnty', 'spot_qnty', 'total_produced', 'yet_to_produced',
        're_iron_qty', 'carton_from', 'carton_to', 'pcs_per_carton'
    ];

    protected $casts = [
        'production_date' => 'date',
        'production_quantity' => 'decimal:4',
        'alter_qnty' => 'decimal:4',
        'reject_qnty' => 'decimal:4',
        'spot_qnty' => 'decimal:4',
        'total_produced' => 'decimal:4',
        'yet_to_produced' => 'decimal:4',
        'carton_qty' => 'decimal:4',
        're_iron_qty' => 'decimal:4',
        'pcs_per_carton' => 'decimal:4',
    ];

    // Scopes for different finishing types
    public function scopeIronEntry($query) {
        return $query->where('production_type', 7);
    }

    public function scopeFinishingEntry($query) {
        return $query->where('production_type', 8);
    }

    public function scopePolyEntry($query) {
        return $query->where('production_type', 11);
    }

    // Relationships
    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }

    public function garmentItem() {
        return $this->belongsTo(GarmentItem::class, 'item_number_id');
    }

    public function country() {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function servingCompany() {
        return $this->belongsTo(Company::class, 'serving_company');
    }

    public function locationInfo() {
        return $this->belongsTo(Location::class, 'location');
    }

    public function floor() {
        return $this->belongsTo(Floor::class, 'floor_id');
    }

    public function productionDetails() {
        return $this->hasMany(FinishingProductionDetail::class, 'mst_id');
    }

    public function cartonDetails() {
        return $this->hasMany(CartonDetail::class, 'mst_id');
    }

    public function washDetails() {
        return $this->hasMany(WashDetail::class, 'mst_id');
    }

    public function qcInspection() {
        return $this->hasOne(QualityInspection::class, 'production_mst_id');
    }

    public function defects() {
        return $this->hasMany(ProductionDefect::class, 'mst_id');
    }

    // Calculate finishing efficiency
    public function calculateFinishingEfficiency() {
        $totalInput = $this->production_quantity + $this->reject_qnty + $this->alter_qnty + $this->spot_qnty;

        if ($totalInput > 0) {
            return ($this->production_quantity / $totalInput) * 100;
        }

        return 0;
    }

    // Calculate carton efficiency
    public function calculateCartonEfficiency() {
        if ($this->pcs_per_carton > 0 && $this->carton_qty > 0) {
            $expectedPcs = $this->carton_qty * $this->pcs_per_carton;
            return ($this->production_quantity / $expectedPcs) * 100;
        }

        return 0;
    }
}

// app/Models/CartonDetail.php
class CartonDetail extends Model
{
    protected $table = 'pro_garments_production_carton_dtls';

    protected $fillable = [
        'mst_id', 'carton_no', 'carton_from', 'carton_to', 'pcs_per_carton',
        'total_pcs', 'carton_weight', 'carton_size'
    ];

    protected $casts = [
        'pcs_per_carton' => 'decimal:4',
        'total_pcs' => 'decimal:4',
        'carton_weight' => 'decimal:2',
    ];

    // Relationships
    public function finishingProduction() {
        return $this->belongsTo(FinishingProduction::class, 'mst_id');
    }

    // Calculate carton range
    public function getCartonRangeAttribute() {
        return $this->carton_from . '-' . $this->carton_to;
    }
}

// app/Models/WashDetail.php
class WashDetail extends Model
{
    protected $table = 'pro_garments_wash_dtls';

    protected $fillable = [
        'mst_id', 'wash_type', 'wash_process', 'wash_time', 'wash_temperature',
        'chemical_used', 'wash_result', 'remarks'
    ];

    protected $casts = [
        'wash_time' => 'decimal:2',
        'wash_temperature' => 'decimal:2',
    ];

    // Relationships
    public function finishingProduction() {
        return $this->belongsTo(FinishingProduction::class, 'mst_id');
    }

    // Get wash type name
    public function getWashTypeNameAttribute() {
        $washTypes = [
            1 => 'Enzyme Wash',
            2 => 'Acid Wash',
            3 => 'Stone Wash',
            4 => 'Bleach Wash',
            5 => 'Normal Wash',
            6 => 'Caustic Wash'
        ];

        return $washTypes[$this->wash_type] ?? 'Unknown';
    }
}

// app/Models/QualityInspection.php
class QualityInspection extends Model
{
    protected $table = 'pro_garments_qc_mst';

    protected $fillable = [
        'qc_no', 'production_mst_id', 'po_break_down_id', 'item_number_id',
        'country_id', 'qc_date', 'qc_by', 'total_checked', 'total_passed',
        'total_rejected', 'qc_status', 'remarks'
    ];

    protected $casts = [
        'qc_date' => 'date',
        'total_checked' => 'decimal:4',
        'total_passed' => 'decimal:4',
        'total_rejected' => 'decimal:4',
    ];

    // Relationships
    public function finishingProduction() {
        return $this->belongsTo(FinishingProduction::class, 'production_mst_id');
    }

    public function poBreakdown() {
        return $this->belongsTo(PoBreakdown::class, 'po_break_down_id');
    }

    public function garmentItem() {
        return $this->belongsTo(GarmentItem::class, 'item_number_id');
    }

    public function country() {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function qcDetails() {
        return $this->hasMany(QualityInspectionDetail::class, 'mst_id');
    }

    // Auto-generate QC number
    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->qc_no)) {
                $model->qc_no = static::generateQcNumber();
            }
        });
    }

    public static function generateQcNumber() {
        $prefix = 'QC-' . date('y');

        $lastQc = static::whereYear('created_at', date('Y'))
            ->orderBy('id', 'desc')
            ->first();

        $nextNum = $lastQc ? (intval(substr($lastQc->qc_no, -4)) + 1) : 1;

        return $prefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    // Calculate quality rate
    public function getQualityRateAttribute() {
        if ($this->total_checked > 0) {
            return ($this->total_passed / $this->total_checked) * 100;
        }

        return 0;
    }

    // Calculate defect rate
    public function getDefectRateAttribute() {
        if ($this->total_checked > 0) {
            return ($this->total_rejected / $this->total_checked) * 100;
        }

        return 0;
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/FinishingProductionRequest.php
class FinishingProductionRequest extends FormRequest
{
    public function rules()
    {
        return [
            'po_break_down_id' => 'required|exists:wo_po_break_down,id',
            'item_number_id' => 'required|exists:lib_garments_item,id',
            'country_id' => 'required|exists:lib_country,id',
            'production_source' => 'required|integer|in:1,3',
            'serving_company' => 'required|exists:lib_company,id',
            'production_date' => 'required|date|before_or_equal:today',
            'production_hour' => 'required|string',
            'production_quantity' => 'required|numeric|min:0.01',
            'production_type' => 'required|integer|in:7,8,11', // Iron, Finishing, Poly
            'reject_qnty' => 'nullable|numeric|min:0',
            'alter_qnty' => 'nullable|numeric|min:0',
            'spot_qnty' => 'nullable|numeric|min:0',
            're_iron_qty' => 'nullable|numeric|min:0',
            'carton_qty' => 'nullable|numeric|min:0',
            'pcs_per_carton' => 'nullable|numeric|min:1',
            'carton_from' => 'nullable|integer|min:1',
            'carton_to' => 'nullable|integer|min:1',
            'location' => 'nullable|exists:lib_location,id',
            'floor_id' => 'nullable|exists:lib_prod_floor,id',
            'supervisor' => 'nullable|string|max:100',
            'challan_no' => 'nullable|string|max:100',
            'remarks' => 'nullable|string|max:500',

            // Carton details validation
            'carton_details' => 'nullable|array',
            'carton_details.*.carton_no' => 'required|string|max:100',
            'carton_details.*.pcs_per_carton' => 'required|numeric|min:1',
            'carton_details.*.carton_weight' => 'nullable|numeric|min:0',
            'carton_details.*.carton_size' => 'nullable|string|max:100',

            // Wash details validation
            'wash_details' => 'nullable|array',
            'wash_details.*.wash_type' => 'required|integer|in:1,2,3,4,5,6',
            'wash_details.*.wash_process' => 'required|string|max:200',
            'wash_details.*.wash_time' => 'nullable|numeric|min:0',
            'wash_details.*.wash_temperature' => 'nullable|numeric|min:0',
            'wash_details.*.chemical_used' => 'nullable|string|max:500',

            // QC details validation
            'qc_details' => 'nullable|array',
            'qc_details.qc_by' => 'nullable|string|max:100',
            'qc_details.total_checked' => 'nullable|numeric|min:0',
            'qc_details.qc_defects' => 'nullable|array',
            'qc_details.qc_defects.*.defect_type_id' => 'required|exists:lib_defect_name,id',
            'qc_details.qc_defects.*.defect_point_id' => 'required|exists:lib_defect_name,id',
            'qc_details.qc_defects.*.defect_qty' => 'required|numeric|min:0.01',
            'qc_details.qc_defects.*.severity_level' => 'required|integer|in:1,2,3',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validate against yet to process quantity
            if ($this->has('po_break_down_id') && $this->has('item_number_id') && $this->has('country_id')) {
                $yetToProcess = $this->calculateYetToProcess();
                if ($this->production_quantity > $yetToProcess) {
                    $validator->errors()->add(
                        'production_quantity',
                        'Production quantity cannot exceed yet to process quantity: ' . $yetToProcess
                    );
                }
            }

            // Validate re-iron quantity
            if ($this->production_type == 7 && $this->re_iron_qty > $this->production_quantity) {
                $validator->errors()->add(
                    're_iron_qty',
                    'Re-iron quantity cannot exceed iron quantity'
                );
            }

            // Validate carton details
            if ($this->carton_qty > 0) {
                if (empty($this->pcs_per_carton)) {
                    $validator->errors()->add(
                        'pcs_per_carton',
                        'Pieces per carton is required when carton quantity is specified'
                    );
                }

                if ($this->carton_qty > $this->production_quantity) {
                    $validator->errors()->add(
                        'carton_qty',
                        'Carton quantity cannot exceed production quantity'
                    );
                }
            }

            // Validate carton range
            if ($this->carton_from && $this->carton_to) {
                if ($this->carton_to < $this->carton_from) {
                    $validator->errors()->add(
                        'carton_to',
                        'Carton to must be greater than or equal to carton from'
                    );
                }
            }
        });
    }

    private function calculateYetToProcess()
    {
        // Calculate based on production type
        $productionType = $this->production_type;
        $previousType = $productionType - 1; // Previous process type

        if ($productionType == 7) { // Iron Entry
            $previousType = 5; // Sewing Output
        } elseif ($productionType == 11) { // Poly Entry
            $previousType = 8; // Finishing Entry
        }

        $inputQty = FinishingProduction::where('po_break_down_id', $this->po_break_down_id)
            ->where('item_number_id', $this->item_number_id)
            ->where('country_id', $this->country_id)
            ->where('production_type', $previousType)
            ->sum('production_quantity');

        $previousOutput = FinishingProduction::where('po_break_down_id', $this->po_break_down_id)
            ->where('item_number_id', $this->item_number_id)
            ->where('country_id', $this->country_id)
            ->where('production_type', $productionType)
            ->sum('production_quantity');

        return $inputQty - $previousOutput;
    }
}
```

### 3. Controller Structure
```php
// app/Http/Controllers/FinishingProductionController.php
class FinishingProductionController extends Controller
{
    public function ironEntryStore(FinishingProductionRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create iron entry
            $ironEntry = FinishingProduction::create([
                'po_break_down_id' => $request->po_break_down_id,
                'item_number_id' => $request->item_number_id,
                'country_id' => $request->country_id,
                'production_source' => $request->production_source,
                'serving_company' => $request->serving_company,
                'location' => $request->location,
                'production_date' => $request->production_date,
                'production_hour' => $request->production_hour,
                'production_quantity' => $request->production_quantity,
                'production_type' => 7, // Iron Entry
                're_iron_qty' => $request->re_iron_qty ?? 0,
                'floor_id' => $request->floor_id,
                'supervisor' => $request->supervisor,
                'challan_no' => $request->challan_no,
                'remarks' => $request->remarks,
            ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Iron entry saved successfully',
                'data' => $ironEntry
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function finishingEntryStore(FinishingProductionRequest $request)
    {
        DB::beginTransaction();
        try {
            // Create finishing entry
            $finishingEntry = FinishingProduction::create([
                'po_break_down_id' => $request->po_break_down_id,
                'item_number_id' => $request->item_number_id,
                'country_id' => $request->country_id,
                'production_source' => $request->production_source,
                'serving_company' => $request->serving_company,
                'location' => $request->location,
                'production_date' => $request->production_date,
                'production_hour' => $request->production_hour,
                'production_quantity' => $request->production_quantity,
                'production_type' => 8, // Finishing Entry
                'reject_qnty' => $request->reject_qnty ?? 0,
                'alter_qnty' => $request->alter_qnty ?? 0,
                'spot_qnty' => $request->spot_qnty ?? 0,
                'carton_qty' => $request->carton_qty ?? 0,
                'pcs_per_carton' => $request->pcs_per_carton ?? 0,
                'carton_from' => $request->carton_from ?? 0,
                'carton_to' => $request->carton_to ?? 0,
                'floor_id' => $request->floor_id,
                'supervisor' => $request->supervisor,
                'challan_no' => $request->challan_no,
                'remarks' => $request->remarks,
            ]);

            // Create carton details
            if (!empty($request->carton_details)) {
                foreach ($request->carton_details as $carton) {
                    CartonDetail::create([
                        'mst_id' => $finishingEntry->id,
                        'carton_no' => $carton['carton_no'],
                        'carton_from' => $carton['carton_from'] ?? 0,
                        'carton_to' => $carton['carton_to'] ?? 0,
                        'pcs_per_carton' => $carton['pcs_per_carton'],
                        'total_pcs' => $carton['total_pcs'] ?? 0,
                        'carton_weight' => $carton['carton_weight'] ?? 0,
                        'carton_size' => $carton['carton_size'] ?? null,
                    ]);
                }
            }

            // Create wash details
            if (!empty($request->wash_details)) {
                foreach ($request->wash_details as $wash) {
                    WashDetail::create([
                        'mst_id' => $finishingEntry->id,
                        'wash_type' => $wash['wash_type'],
                        'wash_process' => $wash['wash_process'],
                        'wash_time' => $wash['wash_time'] ?? 0,
                        'wash_temperature' => $wash['wash_temperature'] ?? 0,
                        'chemical_used' => $wash['chemical_used'] ?? null,
                        'wash_result' => $wash['wash_result'] ?? null,
                        'remarks' => $wash['remarks'] ?? null,
                    ]);
                }
            }

            // Create QC inspection
            if (!empty($request->qc_details)) {
                $qcInspection = QualityInspection::create([
                    'production_mst_id' => $finishingEntry->id,
                    'po_break_down_id' => $request->po_break_down_id,
                    'item_number_id' => $request->item_number_id,
                    'country_id' => $request->country_id,
                    'qc_date' => $request->production_date,
                    'qc_by' => $request->qc_details['qc_by'] ?? null,
                    'total_checked' => $request->qc_details['total_checked'] ?? 0,
                    'total_passed' => $request->production_quantity,
                    'total_rejected' => ($request->reject_qnty ?? 0) + ($request->alter_qnty ?? 0) + ($request->spot_qnty ?? 0),
                    'qc_status' => 1, // Pending
                ]);

                // Create QC defect details
                if (!empty($request->qc_details['qc_defects'])) {
                    foreach ($request->qc_details['qc_defects'] as $defect) {
                        QualityInspectionDetail::create([
                            'mst_id' => $qcInspection->id,
                            'defect_type_id' => $defect['defect_type_id'],
                            'defect_point_id' => $defect['defect_point_id'],
                            'defect_qty' => $defect['defect_qty'],
                            'severity_level' => $defect['severity_level'],
                            'action_taken' => $defect['action_taken'] ?? null,
                            'remarks' => $defect['remarks'] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Finishing entry saved successfully',
                'data' => $finishingEntry
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function getFinishingEfficiency(Request $request)
    {
        $poId = $request->po_id;
        $itemId = $request->item_id;
        $countryId = $request->country_id;
        $date = $request->date;

        $finishingData = FinishingProduction::where('po_break_down_id', $poId)
            ->where('item_number_id', $itemId)
            ->where('country_id', $countryId)
            ->where('production_date', $date)
            ->where('production_type', 8) // Finishing
            ->first();

        if (!$finishingData) {
            return response()->json(['error' => 'Finishing data not found'], 404);
        }

        $efficiency = $finishingData->calculateFinishingEfficiency();
        $qualityRate = $finishingData->calculateQualityRate();

        return response()->json([
            'finishing_qty' => $finishingData->production_quantity,
            'reject_qty' => $finishingData->reject_qnty,
            'alter_qty' => $finishingData->alter_qnty,
            'spot_qty' => $finishingData->spot_qnty,
            'efficiency' => round($efficiency, 2),
            'quality_rate' => round($qualityRate, 2),
            'carton_qty' => $finishingData->carton_qty
        ]);
    }
}
```

This completes the comprehensive Finishing Management documentation with Laravel migration recommendations. The documentation includes all form fields, validation rules, database schema, business logic examples, and modern Laravel implementation patterns for finishing operations including iron entry, finishing entry, poly entry, packing & finishing, washing processes, quality control, and shipment preparation.
