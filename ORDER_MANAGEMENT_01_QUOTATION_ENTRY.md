# Order Management Module - Quotation Entry Sub-module

## Overview
The Quotation Entry module (`quotation_entry.php`) is the first step in the order management workflow. It allows users to create price quotations for potential orders, including detailed cost breakdowns and pricing calculations.

## Form Structure

### Master Form: `quotationmst_1`

#### Required Fields (Must Entry)
```javascript
// Validation Rule from quotation_entry.php line 2489
form_validation('cbo_company_name*cbo_buyer_name*txt_style_ref*cbo_currercy*txt_exchange_rate*cbo_costing_per*cbo_order_uom*item_id*txt_quotation_date','Company Name*Buyer Name*Style Ref*Currency*Exchange Rate*Costing Per*UOM*Item*Quot Date')
```

#### Complete Field Specifications

| Field Name | HTML ID | Type | Required | Max Length | Validation | Description |
|------------|---------|------|----------|------------|------------|-------------|
| **Quotation ID** | `txt_quotation_id` | text_boxes | No | - | readonly | Auto-generated, browse popup |
| **Inquiry ID** | `txt_inquery_prifix` | text_boxes | Conditional | - | readonly | Browse popup for inquiry |
| **Company** | `cbo_company_name` | dropdown | **Yes** | - | - | Company selection |
| **Buyer** | `cbo_buyer_name` | dropdown | **Yes** | - | - | Buyer selection (loaded based on company) |
| **Style Reference** | `txt_style_ref` | text_boxes | **Yes** | 75 chars | maxlength="75" | Style reference number |
| **Revised No** | `txt_revised_no` | text_boxes_numeric | No | - | - | Revision number |
| **Product Department** | `cbo_pord_dept` | dropdown | No | - | - | Product department selection |
| **Product Code** | `txt_product_code` | text_boxes | No | 10 chars | maxlength="10" | Product code |
| **Style Description** | `txt_style_desc` | text_boxes | No | 100 chars | maxlength="100" | Style description |
| **M. List No** | `txt_m_list_no` | text_boxes | No | - | - | Master list number |
| **Currency** | `cbo_currercy` | dropdown | **Yes** | - | onChange="check_exchange_rate()" | Currency selection |
| **Exchange Rate** | `txt_exchange_rate` | text_boxes_numeric | **Yes** | - | readonly, onChange="calculate_cm_cost_with_method()" | Auto-populated exchange rate |
| **Agent** | `cbo_agent` | dropdown | No | - | - | Agent selection (loaded based on company) |
| **Offer Quantity** | `txt_offer_qnty` | text_boxes_numeric | No | - | - | Offered quantity |
| **Region** | `cbo_region` | dropdown | No | - | - | Region selection |
| **Color Range** | `cbo_color_range` | dropdown | No | - | - | Color range selection |
| **Incoterm** | `cbo_inco_term` | dropdown | No | - | - | Incoterm selection |
| **Incoterm Place** | `txt_incoterm_place` | text_boxes | No | 100 chars | maxlength="100" | Incoterm place |
| **Machine/Line** | `txt_machine_line` | text_boxes_numeric | No | - | - | Machine/Line count |
| **Production/Line/Hour** | `txt_prod_line_hr` | text_boxes_numeric | No | - | - | Production per line per hour |
| **Costing Per** | `cbo_costing_per` | dropdown | **Yes** | - | onChange="change_caption_cost_dtls()" | Costing per unit (1 Pcs, 1 Dozen, etc.) |
| **Quotation Date** | `txt_quotation_date` | datepicker | **Yes** | - | onChange="check_exchange_rate()" | Quotation date |
| **OP Date** | `txt_op_date` | datepicker | No | - | onChange="calculate_lead_time()" | Order placement date |
| **Factory** | `txt_factory` | text_boxes | No | 100 chars | maxlength="100" | Factory name |
| **Order UOM** | `cbo_order_uom` | dropdown | **Yes** | - | onChange="change_caption_cost_dtls()" | Unit of measurement |
| **Item Details** | `item_id` | hidden | **Yes** | - | - | Item details (set via popup) |
| **Estimated Ship Date** | `txt_est_ship_date` | datepicker | No | - | onChange="calculate_lead_time()" | Estimated shipment date |
| **Lead Time** | `txt_lead_time` | text_boxes | No | - | readonly | Auto-calculated lead time |
| **Sewing SMV** | `txt_sew_smv` | text_boxes_numeric | No | - | onChange="calculate_cm_cost_with_method()" | Sewing standard minute value |
| **Sewing Efficiency %** | `txt_sew_efficiency_per` | text_boxes_numeric | No | - | onChange="calculate_cm_cost_with_method()" | Sewing efficiency percentage |
| **Cutting SMV** | `txt_cut_smv` | text_boxes_numeric | No | - | onChange="calculate_cm_cost_with_method()" | Cutting standard minute value |
| **Cutting Efficiency %** | `txt_cut_efficiency_per` | text_boxes_numeric | No | - | onChange="calculate_cm_cost_with_method()" | Cutting efficiency percentage |
| **Season** | `txt_season` | text_boxes | No | 50 chars | maxlength="50" | Season information |
| **Remarks** | `txt_remarks` | text_boxes | No | 500 chars | maxlength="500" | General remarks |
| **BH Merchant** | `txt_bh_marchant` | text_boxes | No | 500 chars | maxlength="500" | Buying house merchant |
| **Approved Status** | `cbo_approved_status` | dropdown | No | - | disabled | Approval status |
| **Ready to Approved** | `cbo_ready_to_approved` | dropdown | No | - | - | Ready for approval flag |

### Cost Components Form: `quotationdtls_2`

#### Cost Component Fields
The system includes a comprehensive cost breakdown table with the following components:

| Cost Component | Field Prefix | Description |
|----------------|--------------|-------------|
| **Fabric Cost** | `txt_fabric_pre_cost` | Fabric material cost |
| **Trims Cost** | `txt_trims_pre_cost` | Trims and accessories cost |
| **Embellishment Cost** | `txt_embel_pre_cost` | Embroidery, printing costs |
| **Garments Wash** | `txt_wash_pre_cost` | Washing process costs |
| **Commercial Cost** | `txt_comml_pre_cost` | Commercial/trading costs |
| **Lab Test** | `txt_lab_test_pre_cost` | Testing and certification costs |
| **Inspection** | `txt_inspection_pre_cost` | Quality inspection costs |
| **CM Cost** | `txt_cm_pre_cost` | Cut and make costs |
| **Freight** | `txt_freight_pre_cost` | Freight and logistics costs |
| **Courier Cost** | `txt_currier_pre_cost` | Courier and express costs |
| **Certificate Cost** | `txt_certificate_pre_cost` | Certificate and documentation costs |
| **Operating Expense** | `txt_common_oh_pre_cost` | Operating overhead costs |
| **Depreciation & Amortization** | `txt_depr_amor_pre_cost` | Depreciation costs |
| **Interest** | `txt_interest_pre_cost` | Interest and financial costs |
| **Income Tax** | `txt_income_tax_pre_cost` | Tax obligations |

#### Pricing Fields
| Field Name | HTML ID | Type | Description |
|------------|---------|------|-------------|
| **Total Cost** | `txt_total_pre_cost` | text_boxes_numeric | Sum of all cost components |
| **Commission** | `txt_commission_pre_cost` | text_boxes_numeric | Commission amount |
| **Final Cost/Dzn** | `txt_final_cost_dzn_pre_cost` | text_boxes_numeric | Final cost per dozen |
| **Final Cost/Pcs** | `txt_final_cost_pcs_pre_cost` | text_boxes_numeric | Final cost per piece |
| **1st Quoted Price** | `txt_1st_quoted_price_pre_cost` | text_boxes_numeric | Initial quoted price |
| **Revised Price** | `txt_revised_price_pre_cost` | text_boxes_numeric | Revised price |
| **Confirm Price** | `txt_confirm_price_pre_cost` | text_boxes_numeric | Confirmed price |
| **Margin/Dzn** | `txt_margin_dzn_pre_cost` | text_boxes_numeric | Margin per dozen |

## Database Schema

### Primary Table: `wo_price_quotation`

```sql
CREATE TABLE wo_price_quotation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    inquery_id INT,
    company_id INT NOT NULL,
    buyer_id INT NOT NULL,
    style_ref VARCHAR(75) NOT NULL,
    revised_no INT DEFAULT 0,
    pord_dept INT,
    product_code VARCHAR(10),
    style_desc VARCHAR(100),
    m_list_no VARCHAR(100),
    bh_marchant VARCHAR(500),
    currency INT NOT NULL,
    agent INT,
    offer_qnty DECIMAL(12,2),
    region INT,
    color_range INT,
    incoterm INT,
    incoterm_place VARCHAR(100),
    machine_line INT,
    prod_line_hr INT,
    costing_per INT NOT NULL,
    quot_date DATE NOT NULL,
    est_ship_date DATE,
    op_date DATE,
    factory VARCHAR(100),
    remarks VARCHAR(500),
    garments_nature INT,
    order_uom INT NOT NULL,
    gmts_item_id TEXT,
    set_break_down TEXT,
    total_set_qnty DECIMAL(12,2),
    cm_cost_predefined_method_id INT,
    exchange_rate DECIMAL(12,4) NOT NULL,
    sew_smv DECIMAL(10,2),
    cut_smv DECIMAL(10,2),
    sew_effi_percent DECIMAL(5,2),
    cut_effi_percent DECIMAL(5,2),
    efficiency_wastage_percent DECIMAL(5,2),
    season VARCHAR(50),
    inserted_by INT,
    insert_date DATETIME,
    updated_by INT,
    update_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0
);
```

### Related Tables

#### `wo_price_quotation_costing_mst` - Cost Summary
```sql
CREATE TABLE wo_price_quotation_costing_mst (
    id INT PRIMARY KEY AUTO_INCREMENT,
    quotation_id INT NOT NULL,
    fabric_cost DECIMAL(12,2),
    fabric_cost_percent DECIMAL(5,2),
    trims_cost DECIMAL(12,2),
    trims_cost_percent DECIMAL(5,2),
    embel_cost DECIMAL(12,2),
    embel_cost_percent DECIMAL(5,2),
    wash_cost DECIMAL(12,2),
    wash_cost_percent DECIMAL(5,2),
    comm_cost DECIMAL(12,2),
    comm_cost_percent DECIMAL(5,2),
    lab_test DECIMAL(12,2),
    lab_test_percent DECIMAL(5,2),
    inspection DECIMAL(12,2),
    inspection_percent DECIMAL(5,2),
    cm_cost DECIMAL(12,2),
    cm_cost_percent DECIMAL(5,2),
    freight DECIMAL(12,2),
    freight_percent DECIMAL(5,2),
    common_oh DECIMAL(12,2),
    common_oh_percent DECIMAL(5,2),
    total_cost DECIMAL(12,2),
    commission DECIMAL(12,2),
    commission_percent DECIMAL(5,2),
    final_cost_dzn DECIMAL(12,2),
    final_cost_pcs DECIMAL(12,2),
    a1st_quoted_price DECIMAL(12,2),
    revised_price DECIMAL(12,2),
    confirm_price DECIMAL(12,2),
    margin_dzn DECIMAL(12,2),
    confirm_date DATE,
    inserted_by INT,
    insert_date DATETIME,
    status_active TINYINT DEFAULT 1,
    is_deleted TINYINT DEFAULT 0
);
```

## Business Logic Examples

### 1. Form Validation
```javascript
function fnc_quotation_entry(operation) {
    if(operation==2) {
        alert("Delete Restricted");
        return;
    }
    
    // Check if inquiry ID is required
    if($("#txt_inquery_id").attr('placeholder')==1) { 
        if (form_validation('txt_inquery_prifix','Inquery ID')==false) {
            return;
        }
    }
    
    // Main validation
    if (form_validation('cbo_company_name*cbo_buyer_name*txt_style_ref*cbo_currercy*txt_exchange_rate*cbo_costing_per*cbo_order_uom*item_id*txt_quotation_date','Company Name*Buyer Name*Style Ref*Currency*Exchange Rate*Costing Per*UOM*Item*Quot Date')==false) {
        return;
    }
    
    // Proceed with form submission
    var data = "action=save_update_delete&operation="+operation+get_submitted_data_string('txt_quotation_id*cbo_company_name*cbo_buyer_name*txt_style_ref*txt_revised_no*cbo_pord_dept*txt_product_code*txt_style_desc*cbo_currercy*cbo_agent*txt_offer_qnty*cbo_region*cbo_color_range*cbo_inco_term*txt_incoterm_place*txt_machine_line*txt_prod_line_hr*cbo_costing_per*txt_quotation_date*txt_est_ship_date*txt_factory*txt_remarks*garments_nature*cbo_order_uom*item_id*set_breck_down*tot_set_qnty*update_id*cbo_approved_status*cm_cost_predefined_method_id*txt_exchange_rate*txt_sew_smv*txt_cut_smv*txt_sew_efficiency_per*txt_cut_efficiency_per*txt_efficiency_wastage*txt_season*txt_op_date*txt_inquery_id*txt_m_list_no*txt_bh_marchant*cbo_ready_to_approved',"../../");
}
```

### 2. Lead Time Calculation
```javascript
function calculate_lead_time() {
    var txt_est_ship_date = document.getElementById('txt_est_ship_date').value;
    var txt_op_date = document.getElementById('txt_op_date').value;
    var lead_time = return_ajax_request_value(txt_est_ship_date+"_"+txt_op_date, 'lead_time_calculate', 'requires/quotation_entry_controller');
    document.getElementById('txt_lead_time').value = trim(lead_time);
}
```

### 3. CM Cost Calculation
```javascript
function calculate_cm_cost_with_method() {
    var cbo_company_name = document.getElementById('cbo_company_name').value;
    var cbo_costing_per = document.getElementById('cbo_costing_per').value;
    var txt_exchange_rate = document.getElementById('txt_exchange_rate').value;
    var txt_sew_smv = document.getElementById('txt_sew_smv').value;
    var txt_sew_efficiency_per = document.getElementById('txt_sew_efficiency_per').value;
    var cbo_currercy = document.getElementById('cbo_currercy').value;
    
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
```

## Dropdown Options

### Currency Options
```php
$currency = array(1=>"Taka",2=>"USD",3=>"EURO",4=>"CHF",5=>"SGD",6=>"Pound",7=>"YEN");
```

### Costing Per Options
```php
$costing_per = array(1=>"1 Dzn",2=>"1 Pcs",3=>"2 Dzn",4=>"3 Dzn",5=>"4 Dzn");
```

### Region Options
```php
$region = array(1=>"Asia",2=>"Europe",3=>"America",4=>"Africa",5=>"Australia");
```

### Color Range Options
```php
$color_range = array(1=>"Light",2=>"Medium",3=>"Dark",4=>"Bright",5=>"Neon");
```

### Incoterm Options
```php
$incoterm = array(1=>"FOB",2=>"CFR",3=>"CIF",4=>"EXW",5=>"FCA",6=>"CPT",7=>"CIP",8=>"DAP",9=>"DDP");
```

## Sample Data Example

### Typical Quotation Entry
```
Quotation ID: QUO-2024-001 (Auto-generated)
Company: ABC Garments Ltd.
Buyer: H&M
Style Reference: HM-SS24-001
Product Department: Knit
Style Description: Men's Basic T-Shirt
Currency: USD
Exchange Rate: 84.50
Costing Per: 1 Dzn
Order UOM: Pcs
Quotation Date: 2024-01-15
Estimated Ship Date: 2024-03-15
Lead Time: 60 days
Sewing SMV: 12.5
Sewing Efficiency: 85%
Season: Spring/Summer 2024

Cost Breakdown (Per Dozen):
- Fabric Cost: $18.50
- Trims Cost: $2.30
- CM Cost: $8.75
- Commercial Cost: $1.20
- Total Cost: $30.75
- Commission: $1.25
- Final Cost/Dzn: $32.00
- Final Cost/Pcs: $2.67
```

## Laravel Migration Recommendations

### 1. Model Structure
```php
// app/Models/Quotation.php
class Quotation extends Model
{
    protected $table = 'wo_price_quotation';
    
    protected $fillable = [
        'company_id', 'buyer_id', 'style_ref', 'currency', 
        'exchange_rate', 'costing_per', 'order_uom', 'quot_date'
        // ... other fields
    ];
    
    protected $casts = [
        'quot_date' => 'date',
        'est_ship_date' => 'date',
        'op_date' => 'date',
        'exchange_rate' => 'decimal:4',
        'offer_qnty' => 'decimal:2',
    ];
    
    // Relationships
    public function company() {
        return $this->belongsTo(Company::class);
    }
    
    public function buyer() {
        return $this->belongsTo(Buyer::class);
    }
    
    public function costingMst() {
        return $this->hasOne(QuotationCostingMst::class, 'quotation_id');
    }
}
```

### 2. Form Request Validation
```php
// app/Http/Requests/QuotationRequest.php
class QuotationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'company_id' => 'required|exists:lib_company,id',
            'buyer_id' => 'required|exists:lib_buyer,id',
            'style_ref' => 'required|string|max:75',
            'currency' => 'required|integer',
            'exchange_rate' => 'required|numeric|min:0.0001',
            'costing_per' => 'required|integer|in:1,2,3,4,5',
            'order_uom' => 'required|integer',
            'quot_date' => 'required|date',
            'product_code' => 'nullable|string|max:10',
            'style_desc' => 'nullable|string|max:100',
            'incoterm_place' => 'nullable|string|max:100',
            'factory' => 'nullable|string|max:100',
            'remarks' => 'nullable|string|max:500',
            'season' => 'nullable|string|max:50',
        ];
    }
    
    public function messages()
    {
        return [
            'company_id.required' => 'Company Name is required',
            'buyer_id.required' => 'Buyer Name is required',
            'style_ref.required' => 'Style Reference is required',
            'currency.required' => 'Currency is required',
            'exchange_rate.required' => 'Exchange Rate is required',
            'costing_per.required' => 'Costing Per is required',
            'order_uom.required' => 'Order UOM is required',
            'quot_date.required' => 'Quotation Date is required',
        ];
    }
}
```

### 3. Controller Structure
```php
// app/Http/Controllers/QuotationController.php
class QuotationController extends Controller
{
    public function create()
    {
        $companies = Company::active()->get();
        $currencies = config('constants.currency');
        $costingPer = config('constants.costing_per');
        $regions = config('constants.region');
        
        return view('quotations.create', compact('companies', 'currencies', 'costingPer', 'regions'));
    }
    
    public function store(QuotationRequest $request)
    {
        DB::beginTransaction();
        try {
            $quotation = Quotation::create($request->validated());
            
            // Create costing master record
            $quotation->costingMst()->create([
                'quotation_id' => $quotation->id,
                // ... costing fields
            ]);
            
            DB::commit();
            return response()->json(['success' => true, 'id' => $quotation->id]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
```

### 4. Vue.js Component Structure
```vue
<template>
  <form @submit.prevent="submitForm">
    <!-- Company Selection -->
    <div class="form-group">
      <label class="required">Company</label>
      <select v-model="form.company_id" @change="loadBuyers" required>
        <option value="">-- Select Company --</option>
        <option v-for="company in companies" :key="company.id" :value="company.id">
          {{ company.company_name }}
        </option>
      </select>
    </div>
    
    <!-- Buyer Selection -->
    <div class="form-group">
      <label class="required">Buyer</label>
      <select v-model="form.buyer_id" required>
        <option value="">-- Select Buyer --</option>
        <option v-for="buyer in buyers" :key="buyer.id" :value="buyer.id">
          {{ buyer.buyer_name }}
        </option>
      </select>
    </div>
    
    <!-- Style Reference -->
    <div class="form-group">
      <label class="required">Style Reference</label>
      <input 
        type="text" 
        v-model="form.style_ref" 
        maxlength="75" 
        required 
        class="form-control"
      />
    </div>
    
    <!-- Currency and Exchange Rate -->
    <div class="form-row">
      <div class="form-group col-md-6">
        <label class="required">Currency</label>
        <select v-model="form.currency" @change="getExchangeRate" required>
          <option v-for="(name, id) in currencies" :key="id" :value="id">
            {{ name }}
          </option>
        </select>
      </div>
      <div class="form-group col-md-6">
        <label class="required">Exchange Rate</label>
        <input 
          type="number" 
          v-model="form.exchange_rate" 
          step="0.0001" 
          readonly 
          required 
          class="form-control"
        />
      </div>
    </div>
    
    <!-- Submit Buttons -->
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save</button>
      <button type="button" @click="copyQuotation" class="btn btn-secondary">Copy</button>
    </div>
  </form>
</template>

<script>
export default {
  data() {
    return {
      form: {
        company_id: '',
        buyer_id: '',
        style_ref: '',
        currency: 2, // Default USD
        exchange_rate: '',
        costing_per: 1, // Default 1 Dzn
        order_uom: 1, // Default Pcs
        quot_date: new Date().toISOString().split('T')[0],
        // ... other fields
      },
      companies: [],
      buyers: [],
      currencies: {},
      errors: {}
    }
  },
  
  methods: {
    async loadBuyers() {
      if (this.form.company_id) {
        const response = await axios.get(`/api/buyers/${this.form.company_id}`);
        this.buyers = response.data;
      }
    },
    
    async getExchangeRate() {
      if (this.form.currency && this.form.quot_date) {
        const response = await axios.get(`/api/exchange-rate/${this.form.currency}/${this.form.quot_date}`);
        this.form.exchange_rate = response.data.rate;
      }
    },
    
    async submitForm() {
      try {
        const response = await axios.post('/api/quotations', this.form);
        if (response.data.success) {
          this.$toast.success('Quotation saved successfully');
          this.$router.push(`/quotations/${response.data.id}`);
        }
      } catch (error) {
        this.errors = error.response.data.errors || {};
        this.$toast.error('Please check the form for errors');
      }
    }
  }
}
</script>
```

This completes the comprehensive documentation for the Quotation Entry sub-module. The documentation includes all form fields, validation rules, database schema, business logic examples, and Laravel migration recommendations with modern Vue.js frontend implementation.
