# Order Management Module - Pre-Cost Entry Sub-module

## Overview
The Pre-Cost Entry module (`pre_cost_entry.php`) is a critical component for calculating detailed cost breakdowns for garment orders. It provides comprehensive costing analysis including fabric, trims, embellishment, CM costs, and other manufacturing expenses to determine the final product cost and pricing.

## Form Structure

### Master Form: `precosting_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from pre_cost_entry.php line 4457
form_validation('txt_job_no*txt_costing_date*cbo_inco_term*txt_incoterm_place*txt_machine_line*txt_prod_line_hr*cbo_costing_per','Job No*Costing Date*Incoterm*Incoterm Palce*Machime/Line*Prod/Line/Hr*Costing Per')
```

#### Complete Master Form Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Job Number** | `txt_job_no` | text_boxes | **Yes** | - | readonly | Job number from order entry |
| **Company** | `cbo_company_name` | dropdown | No | - | onChange loads buyer/agent | Company selection |
| **Quotation ID** | `txt_quotation_id` | text_boxes | No | - | readonly | Related quotation reference |
| **Style Reference** | `txt_style_ref` | text_boxes | No | 75 chars | readonly | Style reference from job |
| **Style Description** | `txt_style_desc` | text_boxes | No | 100 chars | readonly | Style description from job |
| **Buyer** | `cbo_buyer_name` | dropdown | No | - | disabled | Buyer from job (read-only) |
| **Product Department** | `cbo_pord_dept` | dropdown | No | - | disabled | Product department from job |
| **Product Code** | `txt_product_code` | text_boxes | No | - | disabled | Product code from job |
| **Currency** | `cbo_currercy` | dropdown | No | - | disabled | Currency from job |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | No | - | readonly | Auto-populated exchange rate |
| **Agent** | `cbo_agent` | dropdown | No | - | disabled | Agent from job |
| **Job Quantity** | `txt_offer_qnty` | text_boxes_numeric | No | - | - | Job quantity |
| **Region** | `cbo_region` | dropdown | No | - | disabled | Region from job |
| **Costing Date** | `txt_costing_date` | datepicker | **Yes** | - | onChange="check_exchange_rate()" | Costing calculation date |
| **Incoterm** | `cbo_inco_term` | dropdown | **Yes** | - | - | Incoterm selection |
| **Incoterm Place** | `txt_incoterm_place` | text_boxes | **Yes** | 100 chars | - | Incoterm place |
| **Machine/Line** | `txt_machine_line` | text_boxes_numeric | **Yes** | - | - | Machine or line count |
| **Production/Line/Hour** | `txt_prod_line_hr` | text_boxes_numeric | **Yes** | - | - | Production per line per hour |
| **Costing Per** | `cbo_costing_per` | dropdown | **Yes** | - | onChange="change_caption_cost_dtls()" | Costing per unit |
| **Order UOM** | `cbo_order_uom` | dropdown | No | - | disabled | Unit of measurement from job |
| **Approved Status** | `cbo_approved_status` | dropdown | No | - | disabled | Approval status |
| **Sewing SMV** | `txt_sew_smv` | text_boxes_numeric | **Yes** | - | onChange="calculate_cm_cost_with_method()" | Sewing standard minute value |
| **Sewing Efficiency %** | `txt_sew_efficiency_per` | text_boxes_numeric | Conditional | - | onChange="calculate_cm_cost_with_method()" | Sewing efficiency percentage |
| **Cutting SMV** | `txt_cut_smv` | text_boxes_numeric | No | - | onChange="calculate_cm_cost_with_method()" | Cutting standard minute value |
| **Cutting Efficiency %** | `txt_cut_efficiency_per` | text_boxes_numeric | No | - | onChange="calculate_cm_cost_with_method()" | Cutting efficiency percentage |
| **Remarks** | `txt_remarks` | text_boxes | No | 500 chars | - | General remarks |
| **Ready to Approved** | `cbo_ready_to_approved` | dropdown | No | - | - | Ready for approval flag |

### Cost Details Form: `quotationdtls_2`

#### Cost Component Fields

| Cost Component | Pre-Cost Field | PO Price Field | Description |
|----------------|----------------|----------------|-------------|
| **Fabric Cost** | `txt_fabric_pre_cost` | `txt_fabric_po_price` | Main fabric material cost |
| **Trims Cost** | `txt_trim_pre_cost` | `txt_trim_po_price` | Trims and accessories cost |
| **Embellishment Cost** | `txt_embel_pre_cost` | `txt_embel_po_price` | Embroidery, printing, special processes |
| **Garments Wash** | `txt_wash_pre_cost` | `txt_wash_po_price` | Washing and treatment costs |
| **Commercial Cost** | `txt_comml_pre_cost` | `txt_comml_po_price` | Commercial and trading costs |
| **Commission** | `txt_commission_pre_cost` | `txt_commission_po_price` | Agent/buyer commission |
| **Lab Test** | `txt_lab_test_pre_cost` | `txt_lab_test_po_price` | Testing and certification |
| **Inspection** | `txt_inspection_pre_cost` | `txt_inspection_po_price` | Quality inspection costs |
| **CM Cost** | `txt_cm_pre_cost` | `txt_cm_po_price` | Cut and make costs |
| **Freight** | `txt_freight_pre_cost` | `txt_freight_po_price` | Freight and logistics |
| **Courier Cost** | `txt_currier_pre_cost` | `txt_currier_po_price` | Courier and express delivery |
| **Certificate Cost** | `txt_certificate_pre_cost` | `txt_certificate_po_price` | Certificate and documentation |
| **Operating Expense** | `txt_common_oh_pre_cost` | `txt_common_oh_po_price` | Operating overhead costs |
| **Depreciation & Amortization** | `txt_depr_amor_pre_cost` | `txt_depr_amor_po_price` | Depreciation costs |

#### Summary and Pricing Fields

| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Total Cost** | `txt_total_pre_cost` | text_boxes_numeric | Sum of all cost components |
| **Total PO Price** | `txt_total_po_price` | text_boxes_numeric | Total PO price |
| **Final Price/Dzn (Pre-Cost)** | `txt_final_price_dzn_pre_cost` | text_boxes_numeric | Final price per dozen (pre-cost) |
| **Final Price/Dzn (PO)** | `txt_final_price_dzn_po_price` | text_boxes_numeric | Final price per dozen (PO) |
| **Margin/Dzn (Pre-Cost)** | `txt_margin_dzn_pre_cost` | text_boxes_numeric | Margin per dozen (pre-cost) |
| **Margin/Dzn (PO)** | `txt_margin_dzn_po_price` | text_boxes_numeric | Margin per dozen (PO) |
| **Final Price/Pcs (Pre-Cost)** | `txt_final_price_pcs_pre_cost` | text_boxes_numeric | Final price per piece (pre-cost) |
| **Final Price/Pcs (PO)** | `txt_final_price_pcs_po_price` | text_boxes_numeric | Final price per piece (PO) |
| **Margin/Pcs (Pre-Cost)** | `txt_margin_pcs_pre_cost` | text_boxes_numeric | Margin per piece (pre-cost) |
| **Margin/Pcs (PO)** | `txt_margin_pcs_po_price` | text_boxes_numeric | Margin per piece (PO) |
| **Total Pre-Cost/Pcs Set** | `txt_total_pre_cost_psc_set` | text_boxes_numeric | Total pre-cost per piece set |
| **Total PO Price/Pcs Set** | `txt_total_pre_cost_psc_set_po_price` | text_boxes_numeric | Total PO price per piece set |

## Database Schema

### Primary Table: `wo_pre_cost_mst` (Pre-Cost Master)

```sql
CREATE TABLE wo_pre_cost_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    garments_nature INT NOT NULL,
    job_no VARCHAR(100) NOT NULL,
    costing_date DATE NOT NULL,
    incoterm INT NOT NULL,
    incoterm_place VARCHAR(100) NOT NULL,
    machine_line INT NOT NULL,
    prod_line_hr INT NOT NULL,
    costing_per INT NOT NULL,
    copy_quatation INT,
    cm_cost_predefined_method_id INT,
    exchange_rate DECIMAL(12,4),
    sew_smv DECIMAL(10,2),
    cut_smv DECIMAL(10,2),
    sew_effi_percent DECIMAL(5,2),
    cut_effi_percent DECIMAL(5,2),
    efficiency_wastage_percent DECIMAL(5,2),
    remarks VARCHAR(500),
    ready_to_approved INT DEFAULT 2,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    UNIQUE KEY unique_job_costing (job_no),
    INDEX idx_job_no (job_no),
    INDEX idx_costing_date (costing_date)
);
```

### Secondary Table: `wo_pre_cost_dtls` (Pre-Cost Details)

```sql
CREATE TABLE wo_pre_cost_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_no VARCHAR(100) NOT NULL,
    costing_per INT NOT NULL,
    order_uom_id INT,
    fabric_cost DECIMAL(12,2) DEFAULT 0,
    fabric_cost_percent DECIMAL(5,2) DEFAULT 0,
    trims_cost DECIMAL(12,2) DEFAULT 0,
    trims_cost_percent DECIMAL(5,2) DEFAULT 0,
    embel_cost DECIMAL(12,2) DEFAULT 0,
    embel_cost_percent DECIMAL(5,2) DEFAULT 0,
    wash_cost DECIMAL(12,2) DEFAULT 0,
    wash_cost_percent DECIMAL(5,2) DEFAULT 0,
    comm_cost DECIMAL(12,2) DEFAULT 0,
    comm_cost_percent DECIMAL(5,2) DEFAULT 0,
    commission DECIMAL(12,2) DEFAULT 0,
    commission_percent DECIMAL(5,2) DEFAULT 0,
    lab_test DECIMAL(12,2) DEFAULT 0,
    lab_test_percent DECIMAL(5,2) DEFAULT 0,
    inspection DECIMAL(12,2) DEFAULT 0,
    inspection_percent DECIMAL(5,2) DEFAULT 0,
    cm_cost DECIMAL(12,2) DEFAULT 0,
    cm_cost_percent DECIMAL(5,2) DEFAULT 0,
    freight DECIMAL(12,2) DEFAULT 0,
    freight_percent DECIMAL(5,2) DEFAULT 0,
    currier_pre_cost DECIMAL(12,2) DEFAULT 0,
    currier_percent DECIMAL(5,2) DEFAULT 0,
    certificate_pre_cost DECIMAL(12,2) DEFAULT 0,
    certificate_percent DECIMAL(5,2) DEFAULT 0,
    common_oh DECIMAL(12,2) DEFAULT 0,
    common_oh_percent DECIMAL(5,2) DEFAULT 0,
    depr_amor_pre_cost DECIMAL(12,2) DEFAULT 0,
    depr_amor_po_price DECIMAL(12,2) DEFAULT 0,
    total_cost DECIMAL(12,2) DEFAULT 0,
    total_cost_percent DECIMAL(5,2) DEFAULT 0,
    final_cost_dzn DECIMAL(12,2) DEFAULT 0,
    final_cost_pcs DECIMAL(12,2) DEFAULT 0,
    final_cost_set_pcs DECIMAL(12,2) DEFAULT 0,
    margin_dzn DECIMAL(12,2) DEFAULT 0,
    margin_dzn_percent DECIMAL(5,2) DEFAULT 0,
    margin_pcs_set DECIMAL(12,2) DEFAULT 0,
    margin_pcs_set_percent DECIMAL(5,2) DEFAULT 0,
    a1st_quoted_price DECIMAL(12,2) DEFAULT 0,
    confirm_price DECIMAL(12,2) DEFAULT 0,
    revised_price DECIMAL(12,2) DEFAULT 0,
    price_with_commn_dzn DECIMAL(12,2) DEFAULT 0,
    price_with_commn_pcs DECIMAL(12,2) DEFAULT 0,
    price_with_commn_set_pcs DECIMAL(12,2) DEFAULT 0,
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    UNIQUE KEY unique_job_dtls (job_no),
    INDEX idx_job_no (job_no)
);
```

### Related Tables

#### `wo_pre_cost_fabric_cost_dtls` - Fabric Cost Details
```sql
CREATE TABLE wo_pre_cost_fabric_cost_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_no VARCHAR(100) NOT NULL,
    item_number_id INT,
    body_part_id INT,
    fab_nature_id INT,
    color_type_id INT,
    lib_yarn_count_deter_id INT,
    construction VARCHAR(500),
    composition VARCHAR(500),
    fabric_description VARCHAR(500),
    gsm_weight VARCHAR(100),
    avg_cons DECIMAL(12,4),
    fabric_source INT,
    rate DECIMAL(12,4),
    amount DECIMAL(12,2),
    avg_finish_cons DECIMAL(12,4),
    avg_process_loss DECIMAL(5,2),
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    INDEX idx_job_no (job_no)
);
```

#### `wo_pre_cost_trim_cost_dtls` - Trims Cost Details
```sql
CREATE TABLE wo_pre_cost_trim_cost_dtls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_no VARCHAR(100) NOT NULL,
    trim_group INT,
    description VARCHAR(500),
    brand_sup_ref VARCHAR(100),
    cons_uom INT,
    cons_dzn_gmts DECIMAL(12,4),
    rate DECIMAL(12,4),
    amount DECIMAL(12,2),
    apvl_req INT,
    nominated_supp_multi VARCHAR(500),
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0,
    
    FOREIGN KEY (job_no) REFERENCES wo_po_details_master(job_no),
    INDEX idx_job_no (job_no)
);
```

## Business Logic Examples

### 1. Master Form Validation
```javascript
function fnc_precosting_entry(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    // Check CM cost method specific validation
    if(document.getElementById('cm_cost_predefined_method_id').value==1) {
        var sew_efficiency_per = document.getElementById('txt_sew_efficiency_per').value;
        if(sew_efficiency_per=="") {
            alert("Insert Sew Efficiency %");
            return;
        }
    }
    
    // Main validation
    if (form_validation('txt_job_no*txt_costing_date*cbo_inco_term*txt_incoterm_place*txt_machine_line*txt_prod_line_hr*cbo_costing_per','Job No*Costing Date*Incoterm*Incoterm Palce*Machime/Line*Prod/Line/Hr*Costing Per')==false) {
        return;
    }
    
    // Prepare data for submission
    var data = "action=save_update_delete&operation="+operation+get_submitted_data_string('txt_job_no*garments_nature*cbo_company_name*cbo_buyer_name*txt_style_ref*txt_style_desc*cbo_pord_dept*txt_product_code*cbo_currercy*cbo_agent*txt_offer_qnty*cbo_region*txt_costing_date*cbo_inco_term*txt_incoterm_place*txt_machine_line*txt_prod_line_hr*cbo_costing_per*cbo_order_uom*set_breck_down*item_id*tot_set_qnty*txt_quotation_id*copy_quatation_id*cm_cost_predefined_method_id*txt_exchange_rate*txt_sew_smv*txt_cut_smv*txt_sew_efficiency_per*txt_cut_efficiency_per*txt_efficiency_wastage*txt_remarks*update_id*cbo_ready_to_approved',"../../");
}
```

### 2. CM Cost Calculation Methods
```javascript
function calculate_cm_cost_with_method() {
    var cm_cost_method = document.getElementById('cm_cost_predefined_method_id').value;
    var cbo_company_name = document.getElementById('cbo_company_name').value;
    var cbo_costing_per = document.getElementById('cbo_costing_per').value;
    var txt_exchange_rate = document.getElementById('txt_exchange_rate').value;
    var txt_sew_smv = document.getElementById('txt_sew_smv').value;
    var txt_sew_efficiency_per = document.getElementById('txt_sew_efficiency_per').value;
    var cbo_currercy = document.getElementById('cbo_currercy').value;
    
    // Method 1: CM Cost = SMV*CPM + (SMV*CPM) * Efficiency Wastage%
    // Method 2: CM Cost = CU(SMV*CPM/Efficiency %) + SF(SMV*CPM/Efficiency %)
    // Method 3: CM Cost = {(MCE/26)/NFM)*MPL)}/[{(PHL)*WH}]*Costing Per/Exchange Rate
    
    if(cm_cost_method != 0) {
        var cm_cost_data = return_global_ajax_value(cbo_company_name+"_"+cm_cost_method+"_"+txt_sew_smv+"_"+txt_sew_efficiency_per, 'cm_cost_predefined_method', '', 'requires/pre_cost_entry_controller');
        var cm_cost_data_arr = cm_cost_data.split("_");
        var per_product_cost = cm_cost_data_arr[0];
        
        // Calculate based on costing per
        if(cbo_costing_per==1) {
            var cm_cost = (per_product_cost*12)/txt_exchange_rate;
        }
        else if(cbo_costing_per==2) {
            var cm_cost = per_product_cost/txt_exchange_rate;
        }
        else if(cbo_costing_per==3) {
            var cm_cost = (per_product_cost*24)/txt_exchange_rate;
        }
        else if(cbo_costing_per==4) {
            var cm_cost = (per_product_cost*36)/txt_exchange_rate;
        }
        else if(cbo_costing_per==5) {
            var cm_cost = (per_product_cost*48)/txt_exchange_rate;
        }
        
        if(cm_cost != Infinity) {
            document.getElementById('txt_cm_pre_cost').value = number_format_common(cm_cost,1,0,cbo_currercy);
            calculate_main_total();
        }
    }
}
```

### 3. Main Total Calculation
```javascript
function calculate_main_total() {
    var currency = (document.getElementById('cbo_currercy').value)*1;
    var cbo_costing_per = (document.getElementById('cbo_costing_per').value)*1;
    var cbo_order_uom = (document.getElementById('cbo_order_uom').value)*1;
    var tot_set_qnty = (document.getElementById('tot_set_qnty').value)*1;
    
    // Get all cost components
    var txt_fabric_pre_cost = (document.getElementById('txt_fabric_pre_cost').value)*1;
    var txt_trim_pre_cost = (document.getElementById('txt_trim_pre_cost').value)*1;
    var txt_embel_pre_cost = (document.getElementById('txt_embel_pre_cost').value)*1;
    var txt_wash_pre_cost = (document.getElementById('txt_wash_pre_cost').value)*1;
    var txt_comml_pre_cost = (document.getElementById('txt_comml_pre_cost').value)*1;
    var txt_commission_pre_cost = (document.getElementById('txt_commission_pre_cost').value)*1;
    var txt_lab_test_pre_cost = (document.getElementById('txt_lab_test_pre_cost').value)*1;
    var txt_inspection_pre_cost = (document.getElementById('txt_inspection_pre_cost').value)*1;
    var txt_cm_pre_cost = (document.getElementById('txt_cm_pre_cost').value)*1;
    var txt_freight_pre_cost = (document.getElementById('txt_freight_pre_cost').value)*1;
    var txt_currier_pre_cost = (document.getElementById('txt_currier_pre_cost').value)*1;
    var txt_certificate_pre_cost = (document.getElementById('txt_certificate_pre_cost').value)*1;
    var txt_common_oh_pre_cost = (document.getElementById('txt_common_oh_pre_cost').value)*1;
    var txt_depr_amor_pre_cost = (document.getElementById('txt_depr_amor_pre_cost').value)*1;
    
    // Calculate total cost
    var txt_total_pre_cost = txt_fabric_pre_cost + txt_trim_pre_cost + txt_embel_pre_cost + txt_wash_pre_cost + txt_comml_pre_cost + txt_lab_test_pre_cost + txt_inspection_pre_cost + txt_cm_pre_cost + txt_freight_pre_cost + txt_currier_pre_cost + txt_certificate_pre_cost + txt_common_oh_pre_cost + txt_depr_amor_pre_cost;
    
    document.getElementById('txt_total_pre_cost').value = number_format_common(txt_total_pre_cost, 1, 0, currency);
    
    // Calculate final prices
    var txt_final_price_dzn_pre_cost = txt_total_pre_cost + txt_commission_pre_cost;
    document.getElementById('txt_final_price_dzn_pre_cost').value = number_format_common(txt_final_price_dzn_pre_cost, 1, 0, currency);
    
    // Calculate per piece prices based on costing per
    var txt_final_price_pcs_pre_cost;
    if(cbo_costing_per==1) {
        txt_final_price_pcs_pre_cost = txt_final_price_dzn_pre_cost/12;
    }
    else if(cbo_costing_per==2) {
        txt_final_price_pcs_pre_cost = txt_final_price_dzn_pre_cost/1;
    }
    else if(cbo_costing_per==3) {
        txt_final_price_pcs_pre_cost = txt_final_price_dzn_pre_cost/24;
    }
    else if(cbo_costing_per==4) {
        txt_final_price_pcs_pre_cost = txt_final_price_dzn_pre_cost/36;
    }
    else if(cbo_costing_per==5) {
        txt_final_price_pcs_pre_cost = txt_final_price_dzn_pre_cost/48;
    }
    
    document.getElementById('txt_final_price_pcs_pre_cost').value = number_format_common(txt_final_price_pcs_pre_cost, 1, 0, currency);
    
    // Calculate margin
    var txt_margin_dzn_pre_cost = txt_final_price_dzn_pre_cost - txt_total_pre_cost;
    document.getElementById('txt_margin_dzn_pre_cost').value = number_format_common(txt_margin_dzn_pre_cost, 1, 0, currency);
    
    var txt_margin_pcs_pre_cost = txt_final_price_pcs_pre_cost - (txt_total_pre_cost/12);
    document.getElementById('txt_margin_pcs_pre_cost').value = number_format_common(txt_margin_pcs_pre_cost, 1, 0, currency);
}
```

### 4. Cost Details Form Validation
```javascript
function fnc_quotation_entry_dtls(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    // Budget vs Quotation validation
    var budget_exceeds_quot_id = document.getElementById('budget_exceeds_quot_id').value;
    if(budget_exceeds_quot_id == 2) {
        // Check if costs exceed quotation amounts
        var txt_fabric_pre_cost = (document.getElementById('txt_fabric_pre_cost').value)*1;
        var pri_fabric_pre_cost = (document.getElementById('txt_fabric_pre_cost').getAttribute('pri_fabric_pre_cost'))*1;
        
        if(txt_fabric_pre_cost > pri_fabric_pre_cost) {
            alert("Fabric Cost is greater than Quotation");
            return;
        }
        
        // Similar validation for other cost components...
    }
    
    if (form_validation('cbo_company_name','Company Name')==false) {
        return;
    }
    
    // Prepare data for submission
    var data = "action=save_update_delete_quotation_entry_dtls&operation="+operation+get_submitted_data_string('update_id*cbo_costing_per*cbo_order_uom*update_id_dtls*txt_fabric_pre_cost*txt_fabric_po_price*txt_trim_pre_cost*txt_trim_po_price*txt_embel_pre_cost*txt_embel_po_price*txt_wash_pre_cost*txt_wash_po_price*txt_comml_pre_cost*txt_comml_po_price*txt_commission_pre_cost*txt_commission_po_price*txt_lab_test_pre_cost*txt_lab_test_po_price*txt_inspection_pre_cost*txt_inspection_po_price*txt_cm_pre_cost*txt_cm_po_price*txt_freight_pre_cost*txt_freight_po_price*txt_currier_pre_cost*txt_currier_po_price*txt_certificate_pre_cost*txt_certificate_po_price*txt_common_oh_pre_cost*txt_common_oh_po_price*txt_depr_amor_pre_cost*txt_depr_amor_po_price*txt_total_pre_cost*txt_total_po_price*txt_final_price_dzn_pre_cost*txt_final_price_dzn_po_price*txt_margin_dzn_pre_cost*txt_margin_dzn_po_price*txt_total_pre_cost_psc_set*txt_total_pre_cost_psc_set_po_price*txt_final_price_pcs_pre_cost*txt_final_price_pcs_po_price*txt_margin_pcs_pre_cost*txt_margin_pcs_po_price',"../../");
}
```

### 5. Exchange Rate Check
```javascript
function check_exchange_rate() {
    var cbo_currercy = $('#cbo_currercy').val();
    var costing_date = $('#txt_costing_date').val();
    var response = return_global_ajax_value(cbo_currercy+"**"+costing_date, 'check_conversion_rate', '', 'requires/pre_cost_entry_controller');
    var response = response.split("_");
    $('#txt_exchange_rate').val(response[1]);
}
```

## Dropdown Options

### Incoterm Options
```php
$incoterm = array(1=>"FOB",2=>"CFR",3=>"CIF",4=>"EXW",5=>"FCA",6=>"CPT",7=>"CIP",8=>"DAP",9=>"DDP");
```

### Costing Per Options
```php
$costing_per = array(1=>"1 Dzn",2=>"1 Pcs",3=>"2 Dzn",4=>"3 Dzn",5=>"4 Dzn");
```

### CM Cost Methods
```php
$cm_cost_method = array(1=>"SMV*CPM + Efficiency Wastage%",2=>"SMV*CPM/Efficiency %",3=>"Monthly Cost Method");
```

## Sample Data Example

### Typical Pre-Cost Entry
```
Job Number: FAL-24-001
Company: ABC Garments Ltd.
Style Reference: HM-SS24-T001
Costing Date: 2024-01-20
Incoterm: FOB
Incoterm Place: Chittagong
Machine/Line: 50
Production/Line/Hour: 120
Costing Per: 1 Dzn
Sewing SMV: 8.5
Sewing Efficiency: 85%
Cutting SMV: 2.5
Cutting Efficiency: 90%

Cost Breakdown (Per Dozen):
- Fabric Cost: $18.50
- Trims Cost: $2.30
- Embellishment Cost: $1.20
- Garments Wash: $0.80
- Commercial Cost: $0.45
- Lab Test: $0.15
- Inspection: $0.10
- CM Cost: $3.75
- Freight: $0.25
- Operating Expense: $0.50
- Total Cost: $28.00
- Commission: $1.40
- Final Price/Dzn: $29.40
- Final Price/Pcs: $2.45
- Margin/Dzn: $1.40
- Margin/Pcs: $0.12
```

This completes the comprehensive documentation for the Pre-Cost Entry sub-module. The documentation includes all form fields, validation rules, database schema, business logic examples, and cost calculation methods needed for Laravel migration.
