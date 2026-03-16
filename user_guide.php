<?php
// Include config for database connection
require_once 'config.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ne">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Guide - IT Assets Management System</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        .guide-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .accordion-button {
            font-weight: 600;
            font-size: 16px;
        }
        .accordion-button:not(.collapsed) {
            background-color: #e7f1ff;
            color: #1a365d;
        }
        .step-icon {
            background: #1a365d;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="guide-container">
        <div class="text-center mb-0">
            <img src="images/army_logo.png" alt="Army Logo" style="width:80px;height:auto;" class="mb-3">
        </div>
        <h2 class="text-center text-success"><b>श्री साइबर सुरक्षा निर्देशनालय, जंगी अड्डा।<br></h2>
        <h2 class="text-center text-success mb-4">
            IT Assets Management System </b>
            <b class="d-block text-muted mt-2 fs-6">प्रयोगकर्ता निर्देशिका (User Guide)</b>
        </h2>
        <hr>

        <div class="accordion" id="guideAccordion">
            
            <!-- Login -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                        <span class="step-icon">1</span>
                        लगइन (Login) तथा रजिष्ट्रेशन (Register)
                    </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <h6><b>लगइन (Login):</b></h6>
                        <ul>
                            <li>सिस्टममा प्रवेश गर्नको लागि आफ्नो Username र Password प्रयोग गर्नुहोस्।</li>
                            <li>Admin ले Account Activate गरेपछि मात्र लगइन गर्न सकिन्छ।</li>
                        </ul>
                        <h6 class="mt-3"><b>रजिष्ट्रेशन (Register):</b></h6>
                        <ul>
                            <li>नयाँ प्रयोगकर्ताले पहिले Register गर्नुपर्छ।</li>
                            <li>Register गर्नको लागि लगइन पेजमा रहेको "Register" बटन क्लिक गर्नुहोस्।</li>
                            <li>रजिष्ट्रेशन फाराममा दिनुहोस्:</li>
                            <ul>
                                <li><b>Username/दर्जा नं:</b> आफ्नो दर्जा नं (Personal No.) लेख्नुहोस्।</li>
                                <li><b>Password:</b> आफ्नो पासवर्ड लेख्नुहोस् (कम्तिमा 6 अक्षर)।</li>
                                <li><b>Confirm Password:</b> पासवर्ड पुनः लेख्नुहोस्।</li>
                                <li><b>Full Name:</b> आफ्नो नाम अंग्रेजीमा लेख्नुहोस्।</li>
                                <li><b>नाम (देवानगरी):</b> आफ्नो नाम नेपालीमा लेख्नुहोस्।</li>
                                <li><b>युनिट/कार्यालय:</b> आफ्नो कार्यालय छान्नुहोस्।</li>
                                <li><b>पद (Rank):</b> आफ्नो पद छान्नुहोस्।</li>
                            </ul>
                            <li>"Register" बटन क्लिक गर्नुहोस्।</li>
                            <li>रजिष्ट्रेशन सफल भएपछि Admin ले Account Activate गर्नुपर्छ। अब श्री साइबर सुरक्षा निर्देशनालयमा फोन गरि युजर Active गर्न जानकारी गराउनुहोस्।</li>
                            <li>Admin ले Activate गरेपछि मात्र लगइन गर्न सकिन्छ।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Unit Details -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                        <span class="step-icon">2</span>
                        युनिट विवरण (Unit Details)
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>युनिटको विवरण हेर्नको लागि माथि दायाँतिर रहेको मेन्यूबाट "युनिट विवरण" मा क्लिक गर्नुहोस्।</li>
                            <li>यहाँ आफ्नो युनिटको नाम, जिल्ला, ठेगाना, इमेल, फोन नं र Focal Officer को विवरण हेर्न र परिवर्तन गर्न सकिन्छ।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Computer Details -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                        <span class="step-icon">3</span>
                        कम्प्युटर विवरण दाखिला तथा रिपोर्ट (Computer Details)
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>कम्प्युटरहरुको विवरण दाखिला गर्न "कम्प्युटरहरुको विवरण" मा क्लिक गर्नुहोस्।</li>
                            <li>नयाँ कम्प्युटर दाखिला गर्न फाराम भर्नुहोस्:
                                <ul>
                                    <li>कम्प्युटरको प्रकार (Desktop/Laptop)</li>
                                    <li>शाखा (Department)</li>
                                    <li>निकासाको प्रकार ( Nepali Army Issued / Private Fund)</li>
                                    <li>अप्रेटिङ्ग सिस्टम</li>
                                    <li>प्रोसेसर</li>
                                    <li>RAM (GB)</li>
                                    <li>System Type</li>
                                    <li>Computer Name</li>
                                    <li>Domain/Workgroup</li>
                                    <li>Activation Status</li>
                                    <li>MAC Address</li>
                                    <li>IP Address</li>
                                    <li>Connection Type</li>
                                    <li>Services</li>
                                    <li>Antivirus</li>
                                    <li>Office Package</li>
                                    <li>Internet Browser</li>
                                    <li>Other Software</li>
                                    <li>Remarks</li>
                                </ul>
                            </li>
                            <li>सबै विवरण भरेपछि "Submit" बटन क्लिक गर्नुहोस्।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Network Devices/Routers -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                        <span class="step-icon">4</span>
                        नेटवर्किङ्ग डिभाइस/राउटर दाखिला तथा रिपोर्ट (Network Devices/Routers)
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>राउटर र नेटवर्किङ्ग डिभाइसहरुको विवरण दाखिला गर्न "नेटवर्किङ्ग डिभाइस/ राउटरहरुको विवरण" मा क्लिक गर्नुहोस्।</li>
                            <li>फाराममा दिनुहोस्:
                                <ul>
                                    <li>प्रयोग भैरहेको स्थान (Device Location)</li>
                                    <li>निकासा किसिम (Device Owner)</li>
                                    <li>डिभाईसको प्रकार (Device Type)</li>
                                    <li>नेटको प्रकार (Media Type)</li>
                                    <li>इन्टरनेट सेवा प्रदायक (ISP)</li>
                                    <li>MAC Address</li>
                                    <li>IP Address</li>
                                    <li>Remarks</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Mobile & Other Devices -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                        <span class="step-icon">5</span>
                        मोबाइल तथा अन्य उपकरण दाखिला तथा रिपोर्ट (Mobile & Other Devices)
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>मोबाइल फोन र अन्य उपकरणहरुको विवरण दाखिला गर्न "मोबाइल तथा अन्य उपकरणहरुको विवरण" मा क्लिक गर्नुहोस्।</li>
                            <li>फाराममा दिनुहोस्:
                                <ul>
                                    <li>Device Type</li>
                                    <li>Company Name</li>
                                    <li>Model Number</li>
                                    <li>SIM Number</li>
                                    <li>Mobile Number</li>
                                    <li>IMEI Number</li>
                                    <li>MAC Address</li>
                                    <li>Remarks</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Edit Details -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6">
                        <span class="step-icon">6</span>
                        विवरण सम्पादन (Edit Details)
                    </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>पहिले दाखिला गरेको विवरण परिवर्तन गर्न त्यसको सूचीमा गएर "Edit" बटन क्लिक गर्नुहोस्।</li>
                            <li>फाराम खुल्नेछ, आवश्यक परिवर्तन गरेपछि "Update" बटन क्लिक गर्नुहोस्।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Office Users -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7">
                        <span class="step-icon">7</span>
                        कार्यालय प्रयोगकर्ताहरु (Office Users)
                    </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>आफ्नो कार्यालयका अन्य प्रयोगकर्ताहरु हेर्नको लागि माथि दायाँतिर रहेको आफ्नो नाममा क्लिक गर्नुहोस्।</li>
                            <li>ड्रपडाउनमा "कार्यालय प्रयोगकर्ताहरु" मा क्लिक गर्नुहोस्।</li>
                            <li>यहाँ आफ्नो कार्यालयका सबै प्रयोगकर्ताहरुको सूची देख्न सकिन्छ:</li>
                            <ul>
                                <li>पद (Rank)</li>
                                <li>नाम (Name)</li>
                                <li>दर्जा नं (Personal No.)</li>
                                <li>Username</li>
                                <li>स्थिति (Status - Active/Inactive)</li>
                                <li>हिरा मिति (Entry Date)</li>
                            </ul>
                            <li>Search बक्समा प्रयोगकर्ताको नाम वा Username खोज्न सकिन्छ।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Delete Details -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8">
                        <span class="step-icon">8</span>
                        विवरण मेटाउने (Delete Details)
                    </button>
                </h2>
                <div id="collapse8" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>कुनै विवरण मेटाउनको लागि त्यसको सूचीमा रहेको "Delete" बटन क्लिक गर्नुहोस्।</li>
                            <li>Confirm हुने प्रश्न आएपछि "OK" क्लिक गर्नुहोस्।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9">
                        <span class="step-icon">9</span>
                        पासवर्ड परिवर्तन (Change Password)
                    </button>
                </h2>
                <div id="collapse9" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>आफ्नो पासवर्ड परिवर्तन गर्नको लागि माथि दायाँतिर रहेको आफ्नो नाममा क्लिक गर्नुहोस्।</li>
                            <li>ड्रपडाउनमा "Profile" मा क्लिक गर्नुहोस्।</li>
                            <li>"Change Password" बटन क्लिक गर्नुहोस्।</li>
                            <li>पासवर्ड परिवर्तन फाराममा:</li>
                            <ul>
                                <li>हालको पासवर्ड (Current Password) लेख्नुहोस्।</li>
                                <li>नया पासवर्ड (New Password) लेख्नुहोस्।</li>
                                <li>नया पासवर्ड पुनः (Confirm New Password) लेख्नुहोस्।</li>
                            </ul>
                            <li>"Update Password" बटन क्लिक गर्नुहोस्।</li>
                            <li>सफल भएमा सिस्टमले सूचना देखाउनेछ।</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Logout -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10">
                        <span class="step-icon">10</span>
                        लगआउट (Logout)
                    </button>
                </h2>
                <div id="collapse10" class="accordion-collapse collapse" data-bs-parent="#guideAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>सिस्टमबाट बाहिर आउनको लागि माथि दायाँतिर रहेको गोलो युजर Icon ड्रपडाउनमा क्लिक गर्नुहोस्।</li>
                            <li> अब "Logout" मा क्लिक गर्नुहोस्।</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

        <div class="alert alert-info mt-4">
            <h6><i class="fas fa-info-circle me-2"></i><b><u>महत्वपूर्ण:</u></b></h6>
            <ul class="mb-0">
                <li>सबै * चिन्न भएका फिल्डहरु अनिवार्य रूपमा भर्नुहोस्।</li>
                <li>सही जानकारी दाखिला गर्नुहोस्।</li>
                <li>कुनै समस्या भएमा <b>श्री साइबर सुरक्षा निर्देशनालयको ०१५९७९३१२ </b> नम्बरमा सम्पर्क गरि आवश्यक जानकारी लिनुहोला।</li>
            </ul>
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
