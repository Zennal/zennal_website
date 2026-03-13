<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zennalfinance - Frequently Asked Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet"> -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/flowbite@1.6.5/dist/flowbite.min.js" defer></script>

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

        


        /* Odd accordion items (1st, 3rd, 5th, etc.) */
        h2:nth-child(odd) > [data-accordion-target] {
            background-color: #022B69; /* Light gray */
            color: #ffffff; /* Dark gray text */
            padding: 20px;
            margin-top: 20px;
            /* margin-bottom: 20px; */

        }

        /* Even accordion items (2nd, 4th, 6th, etc.) */
        h2:nth-child(even) > [data-accordion-target] {
            background-color: #00DBC5; /* Light gray */
            color: #ffffff; /* Dark gray text */
            padding: 20px;
            margin-top: 20px;
            /* margin-bottom: 20px; */

        }

      
        [data-accordion-target][aria-expanded="true"] {
            background-color: #00DBC5 !important; /* Blue */
            color: black !important;
            font-weight: bold;
        }

      
           [data-accordion-target][aria-expanded="true"] {
            background-color: #00DBC5 !important; /* Blue */
            color: black !important;
            font-weight: bold;
        }

       
        [data-accordion-target][aria-expanded="true"] svg {
            transform: rotate(180deg);
            transition: transform 0.3s ease-in-out;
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
            <img class="hidden md:block absolute -top-20 left-0 md:top-8 md:left-[500px] max-w-6xl z-1 opacity-25" src="images/heromap.png" alt="">
            <div class="space-y-8 z-2">
                    <div>
                        <h1 class="w-full  md:max-w-3xl font-bold text-black text-5xl md:text-6xl">Frequently Asked Questions</h1> 
                        <!-- <h1 class="w-full  md:max-w-3xl font-bold text-black text-5xl md:text-6xl">Business and SME <span class="text-[#037065]">Loans</span> ...Fast!!</h1> -->
                    </div>
                    <p class="font-normal  md:max-w-3xl  text-lg md:text-lg">We've got answers to your frequently asked questions.</p>                           

            </div>            
        
        </div>


        <!-- hero image section -->
        <div class=" w-full grid grid-cols-1 mt-2 gap-6 pb-8 md:pb-16  ">
            
            <!-- <div class="max-w-full mx-auto bg-gray-900  "> -->
                                    
                    <div class="px-4 md:px-44" id="accordion-collapse" data-accordion="collapse">
                        <h2 id="accordion-collapse-heading-1 rounded-2xl">
                            <button type="button" class="peer-data-[active=false]:bg-[#022B69]  flex items-center justify-between bg-[#022B69] w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 rounded-t-xl focus:ring-4 focus:ring-gray-200  gap-3" data-accordion-target="#accordion-collapse-body-1" aria-expanded="true" aria-controls="accordion-collapse-body-1">
                            <span>How much can I borrow from Zennal Loans and for how long?</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                            </svg>
                            </button>
                        </h2>
                        <div id="accordion-collapse-body-1" class="hidden bg-[#00DBC5]" aria-labelledby="accordion-collapse-heading-1">
                            <div class="p-5 border border-b-0 border-gray-200 bg-[#00DBC5] ">
                            <p class="mb-2 text-gray-900">Your loan offer is determined primarily by your bank account statement. So, ensure that you have consistent inflow into your account to increase your chances of accessing loans. Loan tenors vary per individual/business and are usually between 1 to 12 months.</p>
                            <!-- <p class="text-gray-500">Check out this guide to learn how to <a href="/docs/getting-started/introduction/" class="text-blue-600 dark:text-blue-500 hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p> -->
                            </div>
                        </div>
                        <h2 id="accordion-collapse-heading-2 rounded-2xl ">
                            <button type="button" class="rounded-t-2xl flex items-center data-[active]:bg-blue-600  justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 focus:ring-4 focus:ring-gray-200  gap-3" data-accordion-target="#accordion-collapse-body-2" aria-expanded="false" aria-controls="accordion-collapse-body-2">
                            <span>Can I have more than one running loan?</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                            </svg>
                            </button>
                        </h2>
                        <div id="accordion-collapse-body-2" class="hidden" aria-labelledby="accordion-collapse-heading-2">
                         <div class="p-5 border border-b-0 border-gray-200 bg-[#00DBC5] ">
                            <p class="mb-2 text-gray-900">You can have more than one running loan provided you have adequate debt capacity.</p>
                            </div>
                        </div>
                        <!-- <h2 id="accordion-collapse-heading-3 rounded-2xl">
                            <button type="button" class="rounded-t-2xl flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200  gap-3" data-accordion-target="#accordion-collapse-body-3" aria-expanded="false" aria-controls="accordion-collapse-body-3">
                            <span>Can I get a higher loan amount on my existing loan?</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                            </svg>
                            </button>
                        </h2>
                        <div id="accordion-collapse-body-3" class="hidden" aria-labelledby="accordion-collapse-heading-3">
                             <div class="p-5 border border-b-0 border-gray-200 bg-[#00DBC5] ">
                            <p class="mb-2 text-gray-900">The loan offer accepted at point of application and disbursed cannot be top-up. However, you can access a higher amount on your next application provided you pay back your loan on time.</p>
                            </div>
                        </div> -->

                        <h2 id="accordion-collapse-heading-4 rounded-2xl">
                            <button type="button" class="rounded-t-2xl flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200  gap-3" data-accordion-target="#accordion-collapse-body-4" aria-expanded="false" aria-controls="accordion-collapse-body-4">
                            <span>Are my details shared with a third party company?</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                            </svg>
                            </button>
                        </h2>
                        <div id="accordion-collapse-body-4" class="hidden" aria-labelledby="accordion-collapse-heading-4">
                             <div class="p-5 border border-b-0 border-gray-200 bg-[#00DBC5] ">
                            <p class="mb-2 text-gray-900">We do not share your information with a third party. However, in case of default, we reserve the right to contact your employers, guarantors, report you to a credit bureau and involve a third-party collections body in an attempt to collect amount outstanding.</p>   
                            </div>
                        </div>

                        <h2 id="accordion-collapse-heading-5 rounded-2xl">
                            <button type="button" class="rounded-t-2xl flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200  gap-3" data-accordion-target="#accordion-collapse-body-5" aria-expanded="false" aria-controls="accordion-collapse-body-5">
                            <span>How do I know the amount to repay?</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                            </svg>
                            </button>
                        </h2>
                        <div id="accordion-collapse-body-5" class="hidden" aria-labelledby="accordion-collapse-heading-5">
                             <div class="p-5 border border-b-0 border-gray-200 bg-[#00DBC5] ">
                            <p class="mb-2 text-gray-900">Once, your loan request is approved, a repayment schedule (your loan amount and interest due) is sent to you for you to accept or reject. Aside this, there are no upfront payments or hidden charges on your loan.</p>  

                            </div>
                        </div>

                        <h2 id="accordion-collapse-heading-6 rounded-2xl">
                            <button type="button" class="rounded-t-2xl flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200  gap-3" data-accordion-target="#accordion-collapse-body-6" aria-expanded="false" aria-controls="accordion-collapse-body-6">
                            <span>How do I repay my loan?</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                            </svg>
                            </button>
                        </h2>
                        <div id="accordion-collapse-body-6" class="hidden" aria-labelledby="accordion-collapse-heading-6">
                             <div class="p-5 border border-b-0 border-gray-200 bg-[#00DBC5] ">
                            <p class="mb-2 text-gray-900">Amount due is deducted directly from your account on due date of repayment. To achieve this, you have to enable a Direct Debit Mandate as part of your approved loan acceptance procedure.</p>
                           
                            </div>
                        </div>

                    </div>

            <!-- </div> -->
            
        </div>

      

       
        <?php include('includes/footer.php') ?>