<?php


error_reporting(0);

/* ---------------- Encryption / Decryption ---------------- */
function encrypt($plainText, $key)
{
    $key = hextobin(md5($key));
    $initVector = pack("C*", 0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15);
    $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
    return bin2hex($openMode);
}

function decrypt($encryptedText, $key)
{
    $key = hextobin(md5($key));
    $initVector = pack("C*", 0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15);
    $encryptedText = hextobin($encryptedText);
    return openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
}

function hextobin($hexString)
{
    $length = strlen($hexString);
    $binString = "";
    for ($i = 0; $i < $length; $i += 2) {
        $binString .= pack("H*", substr($hexString, $i, 2));
    }
    return $binString;
}

$response_output = "";
$selected_api = $_GET['api'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $environment = $_POST['environment'] ?? '';
    $access_code = trim($_POST['access_code']);
    $working_key = trim($_POST['working_key']);





if ($_POST['api_type'] === "splitpay") {

    $split_data = [];

    if (isset($_POST['sub_account_id']) && is_array($_POST['sub_account_id'])) {
        foreach ($_POST['sub_account_id'] as $index => $sub_id) {

            if (
                !empty($sub_id) &&
                isset($_POST['split_amount'][$index]) &&
                $_POST['split_amount'][$index] !== ''
            ) {
                $split_data[] = [
                    "splitAmount" => trim($_POST['split_amount'][$index]),
                    "subAccId"    => trim($sub_id)
                ];
            }
        }
    }

    $merchant_json = [
        "reference_no"           => trim($_POST['reference_no']),
        "split_tdr_charge_type"  => trim($_POST['split_tdr_charge_type']),
        "merComm"                => trim($_POST['merComm']),
        "split_data_list"        => $split_data
    ];

    $command = "createSplitPayout";
    $version = trim($_POST['version']);
}




 
    if ($_POST['api_type'] === "payout") {
        $merchant_json = ["settlement_date" => trim($_POST['settlement_date'])];
        $command = "payoutSummary";
        $version = "1.2";
    }


    if ($_POST['api_type'] === "auth") {
        $merchant_json = ["reference_no" => trim($_POST['reference_no'])];
        $command = "authQuery";
    $version = trim($_POST['version']);
    }



    if ($_POST['api_type'] === "getrefund") {
        $merchant_json = ["reference_no" => $_POST['reference_no'],
            "refund_amount" => $_POST['refund_amount'],
            "refund_ref_no" => $_POST['refund_ref_no'],
];
        $command = "refundOrder";
        $version = trim($_POST['version']);
    }




    if ($_POST['api_type'] === "invoicelink") {
        $merchant_json = ["customer_name" => $_POST['customer_name'],
            "bill_delivery_type" => $_POST['bill_delivery_type'],
            "customer_mobile_no" => $_POST['customer_mobile_no'],
            "customer_email_id" => $_POST['customer_email_id'],
            "currency" => $_POST['currency'],
            "valid_for" => $_POST['valid_for'],
            "valid_type" => $_POST['valid_type'],
            "customer_email_subject" => $_POST['customer_email_subject'],
            "amount" => $_POST['amount'],
            "sms_content" => $_POST['sms_content'],
];
        $command = "generateQuickInvoice";
        $version = trim($_POST['version']);
    }




    if ($_POST['api_type'] === "refundenquiry") {
        $merchant_json = ["refund_reference_no" => trim($_POST['refund_reference_no'])];
        $command = "refundEnquiry";
        $version = trim($_POST['version']);
    }



    if ($_POST['api_type'] === "cancelinv") {
        $merchant_json = ["invoice_id" => trim($_POST['invoice_id'])];
        $command = "cancelInvoice";
        $version = trim($_POST['version']);
    }



    if ($_POST['api_type'] === "resendinv") {
        $merchant_json = ["invoice_id" => trim($_POST['invoice_id'])];
        $command = "resendInvoice";
        $version = trim($_POST['version']);
    }




    if ($_POST['api_type'] === "settlement") {
        $merchant_json = [
            "order_no" => $_POST['order_no'],
            "reference_no" => $_POST['reference_no']
        ];
        $command = "getSettlementDetails";
        $version = trim($_POST['version']);
    }



    if ($_POST['api_type'] === "orderLookup") {
        $merchant_json = [
            "order_no" => $_POST['order_no'],
            "reference_no" => $_POST['reference_no'],
            "order_email" => $_POST['order_email'],
            "order_bill_tel" => $_POST['order_bill_tel'],
            "order_country" => $_POST['order_country'],
            "from_date" => $_POST['from_date'],
            "to_date" => $_POST['to_date'],
            "order_max_amount" => $_POST['order_max_amount'],
            "order_min_amount" => $_POST['order_min_amount'],
            "order_status" => $_POST['order_status'],
            "order_fraud_status" => $_POST['order_fraud_status'],
            "order_currency" => $_POST['order_currency'],
            "order_type" => $_POST['order_type'],
            "order_payment_type" => $_POST['order_payment_type'],
            "page_number" => $_POST['page_number']
        ];

        $command = "orderLookup";
        $version = trim($_POST['version']);
    }



if ($_POST['api_type'] === "sistatus") {
        $merchant_json = [
            "si_sub_ref_no" => $_POST['si_sub_ref_no'],
        ];

        $command = "getSIStatus";
        $version = trim($_POST['version']);
    }




if ($_POST['api_type'] === "chargesi") {
        $merchant_json = [
            "si_sub_ref_no" => $_POST['si_sub_ref_no'],
            "si_mer_charge_ref_no" => $_POST['si_mer_charge_ref_no'],
            "si_amount" => $_POST['si_amount'],
            "si_currency" => $_POST['si_currency'],
            "notification_id" => $_POST['notification_id'],
            "si_mer_ref_no1" => $_POST['si_mer_ref_no1'],
            "si_mer_ref_no2" => $_POST['si_mer_ref_no2'],
            "si_mer_ref_no3" => $_POST['si_mer_ref_no3'],
            "si_mer_ref_no4" => $_POST['si_mer_ref_no4'],
            "si_mer_ref_no5" => $_POST['si_mer_ref_no5'],
        ];

        $command = "chargeSI";
        $version = trim($_POST['version']);
    }




if ($_POST['api_type'] === "notification") {
        $merchant_json = [
            "si_sub_ref_no" => $_POST['si_sub_ref_no'],
            "si_mer_charge_ref_no" => $_POST['si_mer_charge_ref_no'],
            "si_amount" => $_POST['si_amount'],
            "si_currency" => $_POST['si_currency'],
            "si_mer_ref_no1" => $_POST['si_mer_ref_no1'],
            "si_mer_ref_no2" => $_POST['si_mer_ref_no2'],
            "si_mer_ref_no3" => $_POST['si_mer_ref_no3'],
            "si_mer_ref_no4" => $_POST['si_mer_ref_no4'],
            "si_mer_ref_no5" => $_POST['si_mer_ref_no5'],
        ];

        $command = "createPreDebitNotification";
        $version = trim($_POST['version']);
    }




if ($_POST['api_type'] === "chargelist") {
        $merchant_json = [
            "si_sub_ref_no" => $_POST['si_sub_ref_no'],
            "pay_date" => $_POST['pay_date'],
            "page_size" => $_POST['page_size'],
            "page_number" => $_POST['page_number'],

         ];

        $command = "getSIChargeList";
        $version = trim($_POST['version']);
    }




if ($_POST['api_type'] === "cancelsi") {
        $merchant_json = [
            "si_sub_ref_no" => $_POST['si_sub_ref_no'],

         ];

        $command = "cancelSI";
        $version = trim($_POST['version']);
    }




     if ($_POST['api_type'] === "payid") {
        $merchant_json = [
            "pay_id" => trim($_POST['pay_id']),
            "page_number" => (int)$_POST['page_number'],
            "no_of_records" => (int)$_POST['no_of_records']
        ];
        $command = "payIdDetails";
        $version = trim($_POST['version']);
    }







     if ($_POST['api_type'] === "changesplit") {
        $merchant_json = [
            "reference_no" => trim($_POST['reference_no']),
        ];
        $command = "changeSplitPayoutStatus";
        $version = trim($_POST['version']);
    }





    if ($_POST['api_type'] === "orderstatus") {
        $order_no     = trim($_POST['order_no']);
        $reference_no = trim($_POST['reference_no']);

        if (empty($order_no) && empty($reference_no)) {
            $response_output = "<pre style='color:red;'>Either Order ID OR Reference Number is mandatory.</pre>";
        } else {
            $merchant_json = [];
            if (!empty($order_no)) $merchant_json["order_no"] = $order_no;
            if (!empty($reference_no)) $merchant_json["reference_no"] = $reference_no;

            $command = "orderStatusTracker";
            $version = trim($_POST['version']);
        }
    }




    if ($_POST['api_type'] === "refund") {
        $reference_no = trim($_POST['reference_no']);
        if (empty($reference_no)) {
            $response_output = "<pre style='color:red;'>Reference Number is mandatory.</pre>";
        } else {
            $merchant_json = ["reference_no" => $reference_no];
            $command = "getRefundDetails";
            $version = trim($_POST['version']);
        }
    }

    if (!empty($merchant_json)) {

        $URL = ($environment === "LIVE" || $environment === "live")
            ? "https://api.ccavenue.com/apis/servlet/DoWebTrans"
            : "https://apitest.ccavenue.com/apis/servlet/DoWebTrans";

        $merchant_data  = json_encode($merchant_json);
        $encrypted_data = encrypt($merchant_data, $working_key);

        $final_data = "enc_request=".$encrypted_data.
                      "&access_code=".$access_code.
                      "&command=".$command.
                      "&request_type=JSON&response_type=JSON".
                      "&version=".$version;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $final_data);

        $result = curl_exec($ch);
        curl_close($ch);

        parse_str($result, $response_array);

        if (isset($response_array['status']) && $response_array['status'] == "1") {
            $decrypted = decrypt(trim($response_array['enc_response']), $working_key);
            $formatted = json_encode(json_decode($decrypted), JSON_PRETTY_PRINT);

            $response_output = "<pre style='background:#f6fff6;padding:15px;border-left:5px solid green;'>$formatted</pre>";

        } else {
            $error_message = isset($response_array['enc_response'])
                ? decrypt(trim($response_array['enc_response']), $working_key)
                : $result;

            $response_output = "<pre style='background:#fff0f0;padding:15px;border-left:5px solid red;'>API Error:\n$error_message</pre>";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>CCAVENUE API</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; padding:40px; }
        .container { max-width:700px; margin:auto; background:#fff; padding:25px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align:center; }
        button { padding:12px 20px; margin:10px 0; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer; width:100%; }
        button:hover { background:#0056b3; }
        label { display:block; margin-top:12px; font-weight:bold; }
        input, select { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px; }
        .back-btn { background:#6c757d; }
        .back-btn:hover { background:#545b62; }
        .response-box { margin-top:20px; }
    </style>
</head>
<body>

<div class="container">

<?php if (!$selected_api): ?>

    <h2>CCAvenue APIs</h2>

<h2>ORDERS RELATED API</h2>

    <a href="?api=orderLookup"><button>ORDER LOOKUP</button></a>
    <a href="?api=orderstatus"><button>ORDER STATUS</button></a>
<h2>REFUND RELATED API</h2>
    <a href="?api=getrefund"><button>GET REFUND</button></a>
    <a href="?api=refund"><button>REFUND DETAILS</button></a>
    <a href="?api=refundenquiry"><button>GET REFUND DETAILS BY REFUND REFERENCE NO.</button></a>
<h2>SETLLEMENT API</h2>
    <a href="?api=payout"><button>PAYOUT SUMMARY</button></a>
    <a href="?api=payid"><button>PAY ID DETAILS</button></a>
    <a href="?api=settlement"><button>ORDER SETTLEMENT DETAIL</button></a>
<h2>STANDARD INSTRUCTIONS API</h2>
    <a href="?api=sistatus"><button>SI Status</button></a>
    <a href="?api=notification"><button>SI HUB Pre-Debit Notification</button></a>
    <a href="?api=chargesi"><button>CHARGE SI</button></a>
    <a href="?api=chargelist"><button>GET SI CHARGE LIST</button></a>
    <a href="?api=cancelsi"><button>CANCEL SI</button></a>
<h2>INVOICE API</h2>
    <a href="?api=invoicelink"><button>INVOICE LINK</button></a>
    <a href="?api=resendinv"><button>RESEND INVOICE</button></a>
    <a href="?api=cancelinv"><button>CANCEL INVOICE</button></a>
<h2>SPLIT API</h2>
<a href="?api=splitpay"><button>SPLIT PAYMENT</button></a>
<a href="?api=changesplit"><button>CHANGE SPLIT STATUS</button></a>
<h2>Other API</h2>
<a href="?api=auth"><button>AUTH QUERY API</button></a>




<?php elseif ($selected_api === "splitpay"): ?>
    <h2>SPLIT PAYMENT</h2>

    <form method="POST">
        <input type="hidden" name="api_type" value="splitpay">

        <label>Environment</label>
        <select name="environment">
            <option value="TEST">Test</option>
            <option value="LIVE">Live</option>
        </select>

        <label>Access Code</label>
        <input type="text" name="access_code" required>

        <label>Working Key</label>
        <input type="text" name="working_key" required>

        <label>Reference No</label>
        <input type="text" name="reference_no" required>

        <label>Split TDR Charge Type</label>
        <select name="split_tdr_charge_type" required>
            <option value="">Select</option>
            <option value="M">Merchant (M)</option>
            <option value="C">Customer (C)</option>
        </select>

        <label>Merchant Commission (merComm)</label>
        <input type="text" name="merComm" required>

        <h3>Split Details</h3>

        <div id="splitWrapper"></div>

        <button type="button" onclick="addSplitRow()">➕ Add Split</button>

        <br><br>

        <label>Version</label>
        <input type="text" name="version" value="1.2">

        <button type="submit">Submit</button>
    </form>

    <a href="ccavenue_all_apis.php">
        <button class="back-btn">Back</button>
    </a>

    <script>
        let count = 0;

        function addSplitRow() {
            count++;

            const wrapper = document.getElementById('splitWrapper');

            const div = document.createElement('div');

            div.innerHTML = `
                <fieldset style="margin-top:15px; padding:10px; border:1px solid #ccc;">
                    <legend>Split #${count}</legend>

                    <label>Sub Account ID</label>
                    <input type="text" name="sub_account_id[]" required>

                    <label>Split Amount</label>
                    <input type="number" name="split_amount[]" step="0.01" required>

                    <button type="button" onclick="this.parentElement.remove()">Remove</button>
                </fieldset>
            `;

            wrapper.appendChild(div);
        }
    </script>






<?php elseif ($selected_api === "sistatus"): ?>

    <h2>SI Status</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="sistatus">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Version</label><input type="text" name="version" value="1.2">
        <label>SI SUB refernce number</label><input type="text" name="si_sub_ref_no" required>
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>





<?php elseif ($selected_api === "notification"): ?>

    <h2>SI HUB Pre-Debit Notification</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="notification">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Version</label><input type="text" name="version" value="1.2">
        <label>SI SUB refernce number</label><input type="text" name="si_sub_ref_no" required>
        <label>SI Merchant reference number</label><input type="text" name="si_mer_charge_ref_no" required>
        <label>SI Amount</label><input type="text" name="si_amount" required>
        <label>SI Currency</label><input type="text" name="si_currency" required>
        <label>SI Merchant reference number 1</label><input type="text" name="si_mer_ref_no1">
        <label>SI Merchant reference number 2</label><input type="text" name="si_mer_ref_no2">
        <label>SI Merchant reference number 3</label><input type="text" name="si_mer_ref_no3">
        <label>SI Merchant reference number 4</label><input type="text" name="si_mer_ref_no4">
        <label>SI Merchant reference number 5</label><input type="text" name="si_mer_ref_no5">

        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>





<?php elseif ($selected_api === "chargesi"): ?>

    <h2>CHARGE SI</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="chargesi">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Version</label><input type="text" name="version" value="1.2">
        <label>SI SUB refernce number</label><input type="text" name="si_sub_ref_no" required>
        <label>SI Merchant reference number</label><input type="text" name="si_mer_charge_ref_no" required>
        <label>SI Amount</label><input type="text" name="si_amount" required>
        <label>SI Currency</label><input type="text" name="si_currency" required>
        <label>SI Notification ID For SI HUB</label><input type="text" name="notification_id">
        <label>SI Merchant reference number 1</label><input type="text" name="si_mer_ref_no1">
        <label>SI Merchant reference number 2</label><input type="text" name="si_mer_ref_no2">
        <label>SI Merchant reference number 3</label><input type="text" name="si_mer_ref_no3">
        <label>SI Merchant reference number 4</label><input type="text" name="si_mer_ref_no4">
        <label>SI Merchant reference number 5</label><input type="text" name="si_mer_ref_no5">

        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>




<?php elseif ($selected_api === "chargelist"): ?>

    <h2>GET SI CHARGE LIST</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="chargelist">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Version</label><input type="text" name="version" value="1.2">
        <label>SI SUB refernce number</label><input type="text" name="si_sub_ref_no" required>
        <label>Pay Date</label><input type="text" name="pay_date">
        <label>Page Size</label><input type="text" name="page_size">
        <label>Page Number</label><input type="text" name="page_number">

        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>




<?php elseif ($selected_api === "cancelsi"): ?>

    <h2>CANCEL SI</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="cancelsi">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Version</label><input type="text" name="version" value="1.2">
        <label>SI SUB refernce number</label><input type="text" name="si_sub_ref_no" required>
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>






<?php elseif ($selected_api === "payout"): ?>
    <h2>GET PAY ID</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="payout">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Settlement Date</label><input type="text" name="settlement_date" required>
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>

   


<?php elseif ($selected_api === "invoicelink"): ?>
    <h2>GET INVOICE LINK</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="invoicelink">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Customer Name</label><input type="text" name="customer_name">
<label>Delivery Type</label>
<select name="bill_delivery_type" id="delivery_type" onchange="toggleFields()">
    <option value="SMS">SMS</option>
    <option value="EMAIL">EMAIL</option>
    <option value="BOTH">BOTH</option>
    <option value="NONE">NONE</option>
</select>
<label id="mobile_label">Customer Mobile No.</label>
<input type="text" name="customer_mobile_no" id="mobile_field">

<label id="email_label">Customer EMAIL ID</label>
<input type="text" name="customer_email_id" id="email_field">        <label>Currency</label><input type="text" name="currency" required>
        <label>Link Valid Type</label>
<select name="valid_type" required>
    <option value="">Select Type</option>
    <option value="minutes">minutes</option>
    <option value="hours">hours</option>
    <option value="days">days</option>
    <option value="months">month</option>
    <option value="years">year</option>
</select>
<label>Link Valid For</label>
<input type="number" name="valid_for" placeholder="Type Numeric Value" required>
        <label>Amount</label><input type="text" name="amount" required>
        <label>EMAIL SUBJECT LINE</label><input type="text" name="customer_email_subject">
<label>SMS TEMPLATE</label>
        <input type="text" name="sms_content" value="Pls call  022-2121212121 to pay your LegalEntity_Name bill #  Invoice_ID for Invoice_Currency Invoice_Amount or pay online at Pay_Link..">
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>



<?php elseif ($selected_api === "settlement"): ?>
    <h2>ORDER SETTLEMENT DETAIL</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="settlement">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Order number</label><input type="text" name="order_no">
        <label>Reference number</label><input type="text" name="reference_no"> 
        <label>Version</label><input type="text" name="version">
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>




<?php elseif ($selected_api === "refundenquiry"): ?>
    <h2>GET REFUND DETAILS BY REFUND REFERENCE NO.</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="refundenquiry">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Refund reference number</label><input type="text" name="refund_reference_no"> 
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>




<?php elseif ($selected_api === "cancelinv"): ?>
    <h2>Cancel Invoice</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="cancelinv">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Invoice ID</label><input type="text" name="invoice_id"> 
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>



<?php elseif ($selected_api === "resendinv"): ?>
    <h2>RESEND INVOICE</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="resendinv">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>Invoice ID</label><input type="text" name="invoice_id"> 
        <label>Version</label><input type="text" name="version">
        <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>




<?php elseif ($selected_api === "getrefund"): ?>
    <h2>GET REFUND</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="getrefund">
        <label>Environment</label>
        <select name="environment"><option value="TEST">Test</option><option value="LIVE">Live</option></select>
        <label>Access Code</label><input type="text" name="access_code" required>
        <label>Working Key</label><input type="text" name="working_key" required>
        <label>CCAvenue reference number</label><input type="text" name="reference_no"> 
        <label>Refund Amount</label><input type="text" name="refund_amount"> 
        <label>Refund reference number</label><input type="text" name="refund_ref_no">
        <label>Version</label><input type="text" name="version">
         <button type="submit">Submit</button>
    </form>
    <a href="ccavenue_all_apis.php"><button class="back-btn">Back</button></a>




<?php elseif ($selected_api === "orderLookup"): ?>
    <h2>ORDER LOOKUP</h2>
    <form method="POST">
        <input type="hidden" name="api_type" value="orderLookup">
        <label>Environment</label>
        <select name="environment">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>
        <label>Access Code</label>
        <input type="text" name="access_code" required>
        <label>Working Key</label>
        <input type="text" name="working_key" required>
        <label>Version</label>
        <input type="text" name="version" value="1.2">

        <label>Order No</label>
        <input type="text" name="order_no">

        <label>Reference No</label>
        <input type="text" name="reference_no">

        <label>Email</label>
        <input type="text" name="order_email">

        <label>Phone</label>
        <input type="text" name="order_bill_tel">

        <label>Country</label>
        <input type="text" name="order_country">

        <label>From Date</label>
        <input type="text" name="from_date">

        <label>To Date</label>
        <input type="text" name="to_date">

        <label>Max Amount</label>
        <input type="text" name="order_max_amount">

        <label>Min Amount</label>
        <input type="text" name="order_min_amount">

        <label>Status</label>
        <input type="text" name="order_status">

        <label>Fraud Status</label>
        <input type="text" name="order_fraud_status">

        <label>Currency</label>
        <input type="text" name="order_currency">

        <label>Order Type</label>
        <input type="text" name="order_type">

        <label>Payment Type</label>
        <input type="text" name="order_payment_type">

        <label>Page Number</label>
        <input type="text" name="page_number">

        <button type="submit">Submit</button>
    </form>




<?php elseif ($selected_api === "payid"): ?>

    <h2>PAY ID DETAILS</h2>

    <form method="POST">
        <input type="hidden" name="api_type" value="payid">

        <label>Environment</label>
        <select name="environment">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>

        <label>Access Code</label>
        <input type="text" name="access_code" required>

        <label>Working Key</label>
        <input type="text" name="working_key" required>

        <label>Version</label>
        <input type="text" name="version" value="1.2">

        <label>Pay ID</label>
        <input type="text" name="pay_id" required>

        <label>Page</label>
        <input type="number" name="page_number" value="1">

        <label>Records</label>
        <input type="number" name="no_of_records" value="10">

        <button type="submit">Submit</button>
    </form>





<?php elseif ($selected_api === "auth"): ?>

    <h2>AUTH QUERY</h2>

    <form method="POST">
        <input type="hidden" name="api_type" value="auth">

        <label>Environment</label>
        <select name="environment">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>

        <label>Access Code</label>
        <input type="text" name="access_code" required>

        <label>Working Key</label>
        <input type="text" name="working_key" required>

        <label>CCAVENUE REFERENCE NO.</label>
        <input type="text" name="reference_no" required>

        <button type="submit">Submit</button>
    </form>





<?php elseif ($selected_api === "changesplit"): ?>

    <h2>CHANGE SPLIT STATUS</h2>

    <form method="POST">
        <input type="hidden" name="api_type" value="changesplit">

        <label>Environment</label>
        <select name="environment">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>

        <label>Access Code</label>
        <input type="text" name="access_code" required>

        <label>Working Key</label>
        <input type="text" name="working_key" required>

        <label>Version</label><input type="text" name="version">

        <label>CCAVENUE REFERENCE NO.</label>
        <input type="text" name="reference_no" required>

        <button type="submit">Submit</button>
    </form>




<?php elseif ($selected_api === "orderstatus"): ?>

    <h2>ORDER STATUS</h2>

    <form method="POST">
        <input type="hidden" name="api_type" value="orderstatus">

        <label>Order No</label>
        <input type="text" name="order_no">

        <label>Reference No</label>
        <input type="text" name="reference_no">

        <label>Access Code</label>
        <input type="text" name="access_code" required>

        <label>Working Key</label>
        <input type="text" name="working_key" required>
        <label>Environment</label>
        <select name="environment">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>

        <button type="submit">Submit</button>
    </form>

<?php elseif ($selected_api === "refund"): ?>

    <h2>REFUND DETAILS</h2>

    <form method="POST">
        <input type="hidden" name="api_type" value="refund">

        <label>Reference No</label>
        <input type="text" name="reference_no" required>

        <label>Access Code</label>
        <input type="text" name="access_code" required>

        <label>Working Key</label>
        <input type="text" name="working_key" required>

        <label>Environment</label>
        <select name="environment">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>

        <button type="submit">Get Refund</button>
    </form>

<?php endif; ?>

<div style="margin-top:20px;">
    <?= $response_output ?>
</div>

</div>

</body>
</html>