<?php
$msg = '';
// $msg = "<span style='color:red;'>Sorry, message could not be sent!</span>";
// $msg = "<span style='color:green;'>Great! Your message has been sent successfully!</span>";



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["fullname"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    // $to = "adebsholey4real@gmail.com"; // Replace with your email
    $to = "credit@zennalfinance.com"; // Replace with your email
    $subject = "Customer Just Submitted Contact Form";
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $email_body = "You have received a new message from the contact form:\n\n";
    $email_body .= "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Phone :\n$phone\n";
    $email_body .= "Subject :\n$subject\n";
    $email_body .= "Message:\n$message\n";

    if (mail($to, $subject, $email_body, $headers)) {
        $msg = "<span style='color:green;'>Great! Your message has been sent successfully!</span>";
    } else {
        $msg = "<span style='color:red;'>Sorry, message could not be sent!</span>";
    }
}

// else {
//     $msg = "Invalid request!";

// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Meta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO Title -->
    <title>Contact Zennal Finance | Apply for Loans & Support in Nigeria</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="Get in touch with Zennal Finance for personal or business loans in Lagos, Lekki, and across Nigeria. Contact us via email, phone, or WhatsApp for fast, reliable, and affordable loan support.">
    <!-- <meta name="keywords" content="Zennal Finance contact, quick loans Nigeria, personal loans Lagos, business loans Lekki, microfinance Nigeria, email Zennal Finance, phone Zennal Finance, WhatsApp Zennal Finance, loan support Nigeria, affordable loans, trusted loan provider Nigeria, financial inclusion Nigeria, fast loan approval"> -->
  
    <meta name="keywords" content="
    Zennal Finance,
    Zennal Finance Nigeria,
    quick loans Nigeria,
    quick loans in Nigeria,
    instant loans Nigeria,
    instant loan app Nigeria,
    personal loans Nigeria,
    personal loans Lagos,
    personal loans in Lagos,
    business loans Nigeria,
    business loans Lekki,
    business loans in Lekki,
    SME loans Nigeria,
    small business loans Nigeria,
    startup loans Nigeria,
    microfinance bank Nigeria,
    microfinance in Nigeria,
    micro loans Nigeria,
    salary loans Nigeria,
    payday loans Nigeria,
    payday loans Lagos,
    short term loans Nigeria,
    short term loans in Nigeria,
    online loan application Nigeria,
    online loans Nigeria,
    loan app Nigeria,
    fast loan approval Nigeria,
    same day loan Nigeria,
    emergency loans Nigeria,
    affordable loans Nigeria,
    low interest loans Nigeria,
    trusted loan provider Nigeria,
    licensed lenders in Nigeria,
    lenders in Nigeria,
    safe loans Nigeria,
    secure loan platform Nigeria,
    digital lending Nigeria,
    fintech loans Nigeria,
    financial services Nigeria,
    financial inclusion Nigeria,
    financial inclusion in Nigeria,
    consumer loans Nigeria,
    working capital loans Nigeria,
    no collateral loans Nigeria,
    collateral free loans Nigeria
    ">


    <!-- Canonical -->
    <link rel="canonical" href="https://www.zennalfinance.com/contact.php">

    <!-- Robots -->
    <meta name="robots" content="index, follow">

    <!-- Author -->
    <meta name="author" content="Zennal Finance">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Zennal Finance">
    <meta property="og:title" content="Contact Zennal Finance - We're Here to Help">
    <meta property="og:description" content="Get in touch with Zennal Finance for quick and affordable loan enquiries, customer support and general information.">
    <meta property="og:url" content="https://www.zennalfinance.com/contact.php">
    <meta property="og:image" content="https://www.zennalfinance.com/images/zennal2.png">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact Zennal Finance">
    <meta name="twitter:description" content="Reach Zennal Finance via email, phone or WhatsApp for loan enquiries and support.">
    <meta name="twitter:image" content="https://www.zennalfinance.com/images/zennal2.png">

    <!-- Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@1.6.5/dist/flowbite.min.js" defer></script>

    <!-- Local Business + Financial Service Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FinancialService",
      "name": "Zennal Finance",
      "url": "https://www.zennalfinance.com",
      "logo": "https://www.zennalfinance.com/images/zennal2.png",
      "description": "Zennal Finance is a dependable, reliable and trusted partner providing quick and affordable personal and business loans.",
      "areaServed": "Nigeria",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Plot 8A, Block 26, Beside De-Lakes Mall, Admiralty Way, Lekki Phase 1",
        "addressLocality": "Lagos",
        "addressCountry": "NG"
      },
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "telephone": "+2348169060001",
          "contactType": "customer support",
          "availableLanguage": "English"
        },
        {
          "@type": "ContactPoint",
          "email": "credit@zennalfinance.com",
          "contactType": "loan enquiries"
        }
      ]
    }
    </script>

    <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "vmk738i8xe");
    </script>


    <!-- <link rel="stylesheet" href="css/main.css"> -->

    <style>
        /* // <uniquifier>: Use a unique and descriptive class name
            // <weight>: Use a value from 100 to 900 */

        .inter-400 {
            font-family: "Inter", sans-serif;
            font-optical-sizing: auto;
            font-weight: 300;
            font-style: normal;
        }

        .montserrat2 {
            font-family: "Montserrat", serif;
            font-optical-sizing: auto;
            font-weight: 500;
            font-style: normal;
        }
    </style>

</head>

<body class="montserrat2 text-[#333333] text-lg">
    <div class="p-0 m-0 h-screen bg-white">

        <?php
        include('includes/nav.php');
        ?>


        <!-- hero -->
        <div class="relative w-full max-w-full overflow-hidden px-4 md:px-44 md:pt-32 pb-6 md:pb-32 mt-8 md:mt-8 ">
            <!-- bg-[url('images/heromap.png')] -->
            <img class="hidden md:block absolute -top-20 left-0 md:top-8 md:left-[500px] max-w-6xl z-1 opacity-25"
                src="images/heromap.png" alt="">
            <div class="space-y-8 z-2">
                <div>
                    <h1 class="w-full  md:max-w-3xl font-bold text-black text-5xl md:text-6xl">Get in touch with us</h1>
                    <!-- <h1 class="w-full  md:max-w-3xl font-bold text-black text-5xl md:text-6xl">Business and SME <span class="text-[#037065]">Loans</span> ...Fast!!</h1> -->
                </div>
                <p class="font-normal  md:max-w-3xl  text-lg md:text-lg">We would love to hear from you</p>

            </div>

        </div>

        <!-- hero image section -->
        <div class=" w-full grid px-4 md:grid-cols-2 gap-6 md:px-32 md:pb-16 md:z-20 ">
            <div class="p-6 bg-[#022B69] text-white space-y-3 rounded-2xl">
                <div class="flex items-center space-x-3 ">
                    <svg width="32" height="32" viewBox="0 0 45 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M44.1475 11.2271C44.4902 10.9526 45 11.2094 45 11.6432V29.75C45 32.0964 43.1104 34 40.7812 34H4.21875C1.88965 34 0 32.0964 0 29.75V11.6521C0 11.2094 0.500977 10.9615 0.852539 11.2359C2.82129 12.7766 5.43164 14.7333 14.3965 21.2943C16.251 22.6578 19.3799 25.5266 22.5 25.5089C25.6377 25.5354 28.8281 22.6047 30.6123 21.2943C39.5771 14.7333 42.1787 12.7677 44.1475 11.2271ZM22.5 22.6667C24.5391 22.7021 27.4746 20.0812 28.9512 19.001C40.6143 10.4745 41.502 9.73073 44.1914 7.60573C44.7012 7.20729 45 6.5875 45 5.93229V4.25C45 1.90365 43.1104 0 40.7812 0H4.21875C1.88965 0 0 1.90365 0 4.25V5.93229C0 6.5875 0.298828 7.19844 0.808594 7.60573C3.49805 9.72187 4.38574 10.4745 16.0488 19.001C17.5254 20.0812 20.4609 22.7021 22.5 22.6667Z"
                            fill="white" />
                    </svg>
                    <p>Email us for :</p>
                </div>
                <p><span>For loan enquiries - </span> <b> <a
                            href="mailto:credit@zennalfinance.com">credit@zennalfinance.com</a></b></p>
                <p><span>For general enquiries - </span> <b> <a
                            href="mailto:info@zennalfinance.com">info@zennalfinance.com</a> </b> </p>
            </div>
            <div class="p-6 bg-[#007569] text-white space-y-3 rounded-2xl">
                <div class="flex items-center space-x-3">
                    <svg width="32" height="32" viewBox="0 0 60 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M51.0134 8.1375C45.4018 2.8875 37.9286 0 29.9866 0C13.5937 0 0.254464 12.45 0.254464 27.75C0.254464 32.6375 1.62054 37.4125 4.21875 41.625L0 56L15.7634 52.1375C20.1027 54.35 24.9911 55.5125 29.9732 55.5125H29.9866C46.3661 55.5125 60 43.0625 60 27.7625C60 20.35 56.625 13.3875 51.0134 8.1375ZM29.9866 50.8375C25.5402 50.8375 21.1875 49.725 17.3973 47.625L16.5 47.125L7.15179 49.4125L9.64286 40.9L9.05357 40.025C6.57589 36.35 5.27679 32.1125 5.27679 27.75C5.27679 15.0375 16.3661 4.6875 30 4.6875C36.6027 4.6875 42.8036 7.0875 47.4643 11.45C52.125 15.8125 54.9911 21.6 54.9777 27.7625C54.9777 40.4875 43.6071 50.8375 29.9866 50.8375ZM43.5402 33.5625C42.8036 33.2125 39.1473 31.5375 38.4643 31.3125C37.7812 31.075 37.2857 30.9625 36.7902 31.6625C36.2946 32.3625 34.875 33.9125 34.433 34.3875C34.0045 34.85 33.5625 34.9125 32.8259 34.5625C28.4598 32.525 25.5938 30.925 22.7143 26.3125C21.9509 25.0875 23.4777 25.175 24.8973 22.525C25.1384 22.0625 25.0179 21.6625 24.8304 21.3125C24.6429 20.9625 23.1562 17.55 22.5402 16.1625C21.9375 14.8125 21.3214 15 20.8661 14.975C20.4375 14.95 19.942 14.95 19.4464 14.95C18.9509 14.95 18.1473 15.125 17.4643 15.8125C16.7812 16.5125 14.8661 18.1875 14.8661 21.6C14.8661 25.0125 17.5312 28.3125 17.8929 28.775C18.2679 29.2375 23.1295 36.2375 30.5893 39.25C35.3036 41.15 37.1518 41.3125 39.5089 40.9875C40.942 40.7875 43.9018 39.3125 44.5179 37.6875C45.1339 36.0625 45.1339 34.675 44.9464 34.3875C44.7723 34.075 44.2768 33.9 43.5402 33.5625Z"
                            fill="white" />
                    </svg>

                    <p>Chat and Speak to us:</p>
                </div>
                <p class="flex items-center w-96 justify-between"><span>Phone Number</span> <u><a
                            href="tel:08169060001">08169060001</a></u></p>
                <p class="flex items-center w-96 justify-between"><span>Whatsapp</span> <u><a
                            href="https://wa.link/6bnukc">08169060001</a></u></p>
            </div>

        </div>


        <!-- pay us a visit -->
        <div class="w-full bg-[#D8E6FC] text-gray-900  mt-8 md:mt-0 md:px-32 md:py-16">

            <div class="max-w-6xl mx-auto">
                <div class=" grid grid-cols-12 gap-2 items-center  ">
                    <div class="col-span-12 md:col-span-5 px-4 md:px-0  ">
                        <div class=" w-full mt-8  items-center  rounded-xl ">
                            <h2 class="w-full mt-4  md:max-w-xl font-bold text-black text-5xl md:text-5xl">Pay us a
                                visit</h2>
                            <p class="font-bold mt-4">Office Address</p>
                            <p class="mt-4">Plot 8A, Block 26, Beside De-Lakes Mall, Admiralty Way, Lekki Phase 1, Lagos
                            </p>
                        </div>

                        <div class=" w-full mt-8  items-center  rounded-xl ">
                            <p class="font-bold mt-4">Opening Hours</p>
                            <p class="flex items-center w-72 justify-between mt-4"><span>Mondays - Fridays</span> <b>8am
                                    - 4pm</b></p>
                            <!-- <p class="flex items-center w-72 justify-between mt-4"><span>Saturday</span>          <b>10am - 2pm</b></p> -->
                        </div>
                    </div>

                    <div class="col-span-12 md:col-span-7 px-4 md:px-24  ">
                        <div class="grid md:grid-cols-3 items-center gap-12 ">
                            <iframe class="rounded-xl w-full md:w-[600px] h-[450px] mb-12 md:mb-0"
                                src="https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d63433.212849674084!2d3.4379835356084403!3d6.448469337120332!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e6!4m5!1s0x103bf56803189701%3A0xf579eecc957e0aa9!2sDELAKES%20MALL%2C%20block%2026%20plot%208%20admiralty%20way%20lekki%201%20lekki%20phase%201%2C%20Eti-Osa%2C%20Lekki!3m2!1d6.448385699999999!2d3.4791835!4m0!5e0!3m2!1sen!2sng!4v1743373327611!5m2!1sen!2sng"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- need further assistance -->
        <div class="w-full bg-white text-gray-900 px-4 py-8 md:px-64  md:py-16">

            <div class="max-w-6xl mx-auto">
                <div class=" grid grid-cols-1 gap-2 items-center  ">
                    <div class="col-span-4 ">
                        <?php
                        if (!empty($msg)) {
                            echo '<div class=" text-center bg-gray-100 rounded-2xl max-w-3xl mx-auto p-4">';
                            echo $msg;
                            echo '
                                    </div>
                                    ';
                        }
                        ?>
                        <div class=" w-full md:mt-2 flex justify-center ">
                            <h2 class="w-full mt-4 text-center  md:max-w-xl font-bold text-black text-4xl">Need further
                                assistance</h2>
                        </div>
                        <div class=" w-full flex justify-center ">

                            <p class=" mt-4 text-center">Fill in the correct details</p>

                        </div>

                        <div class=" w-full mt-8  items-center  rounded-xl ">
                            <form action="" method="POST" class="w-full space-y-6">

                                <div class="mt-2">
                                    <label for="fullname"
                                        class="block mb-2 text-sm font-medium text-gray-900">Fullname*</label>
                                    <input id="fullname" name="fullname" type="text"
                                        aria-describedby="helper-text-explanation"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-900 focus:border-gray-900 block w-full p-2.5  "
                                        placeholder="Enter Fullname">
                                </div>
                                <div class="mt-2 grid grid-cols-2 gap-x-8 items-center w-full">
                                    <div>
                                        <label for="email"
                                            class="block mb-2  w-full text-sm font-medium text-gray-900">Email
                                            Address*</label>
                                        <input id="email" name="email" type="email"
                                            aria-describedby="helper-text-explanation"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-900 focus:border-gray-900 block w-full p-2.5  "
                                            placeholder="Enter Email Address">
                                    </div>

                                    <div>
                                        <label for="phone"
                                            class="block mb-2 w-full text-sm font-medium text-gray-900">Phone
                                            Number*</label>
                                        <input id="phone" name="phone" type="number"
                                            aria-describedby="helper-text-explanation"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-900 focus:border-gray-900 block w-full p-2.5  "
                                            placeholder="Enter Phone Number">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <label for="subject"
                                        class="block mb-2 text-sm font-medium text-gray-900">Subject*</label>
                                    <input id="subject" name="subject" type="text"
                                        aria-describedby="helper-text-explanation"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-900 focus:border-gray-900 block w-full p-2.5"
                                        placeholder="Enter Subject">
                                </div>
                                <div class="mt-2">
                                    <label for="message" class="block mb-2 text-sm font-medium text-gray-900">Your
                                        Message*</label>
                                    <textarea rows="10" id="message" name="message" type="text"
                                        aria-describedby="helper-text-explanation"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-900 focus:border-gray-900 block w-full p-2.5"></textarea>
                                </div>
                                <div class="mt-2">
                                    <button type="submit"
                                        class="text-gray-900 bg-[#00DBC5] hover:bg-[#00DBC5] focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 md:px-8 py-2  md:py-3 text-center ">Submit</button>

                                </div>
                            </form>
                        </div>
                    </div>



                </div>
            </div>

        </div>


        <?php include('includes/footer.php') ?>