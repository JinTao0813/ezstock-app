<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="print_order.css">
    </head>
    <body>

        <div class = "invoice-wrapper" id = "print-area">
            <div class = "invoice">
                <div class = "invoice-container">
                    <div class = "invoice-head">
                        <div class = "invoice-head-top">
                            <div class = "invoice-head-top-left text-start">
                                <img src = "images/printlogo.png">
                            </div>
                            <div class = "invoice-head-top-right text-end">
                                <h3>Invoice</h3>
                            </div>
                        </div>
                        <div class = "hr"></div>
                        <div class = "invoice-head-middle">
                            <div class = "invoice-head-middle-left text-start">
                                <p><span class = "text-bold">Date: </span><?php echo $_GET['sale_date'] ?></p>
                            </div>
                            <div class = "invoice-head-middle-right text-end">
                                <p><span class = "text-bold">Invoice No: </span><?php echo $_GET['sale_id'] ?></p>
                            </div>
                        </div>
                        <div class = "hr"></div>
                        <div class = "invoice-head-bottom">
                            <div class = "invoice-head-bottom-left">
                                <ul>
                                    <li class = 'text-bold'> Bill:</li>
                                    <li><?php echo $_GET['client_name'] ?></li>
                                    <li><?php echo $_GET['client_address'] ?></li>
                                    <li><?php echo $_GET['client_email'] ?></li>
                                    <li><?php echo $_GET['client_contact'] ?></li>
                                </ul>
                            </div>
                            <div class = "invoice-head-bottom-right">
                                <ul class = "text-end">
                                    <li class = 'text-bold'>SHIP TO:</li>
                                    <li>Stock Management</li>
                                    <li>EzStock. Enterprise</li>
                                    <li>88 Jalan Nilam</li>
                                    <li>Taman Teknologi Tinggi Subang</li>
                                    <li>(+60) 139-8888</li>
                                    <li>EzStock@gmail.com</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class = "overflow-view">
                        <div class = "invoice-body">
                            <table>
                                <thead>
                                    <tr>
                                        <td class = "text-bold">Item ID</td>
                                        <td class = "text-bold">Product Name</td>
                                        <td class = "text-bold">Description</td>
                                        <td class = "text-bold">Unit</td>
                                        <td class = "text-bold">Unit Price</td>
                                        <td class = "text-bold">QTY</td>
                                        <td class = "text-bold">Amount(RM)</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo $_GET['product_id'] ?></td>
                                        <td><?php echo $_GET['product_name'] ?></td>
                                        <td><?php echo $_GET['description'] ?></td>
                                        <td><?php echo $_GET['unit'] ?></td>
                                        <td><?php echo $_GET['unit_price'] ?></td>
                                        <td><?php echo $_GET['quantity_sold'] ?></td>
                                        <td class = "text-end"><?php echo $_GET['sales_amount'] ?></td>
                                    </tr>
                                    
                                    
                                    
                                </tbody>
                            </table>
                            <div class = "invoice-body-bottom">
                                <div class = "invoice-body-info-item">
                                    <div class = "info-item-td text-end text-bold">Total:</div>
                                    <div class = "info-item-td text-end"><?php echo $_GET['sales_amount'] ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class = "invoice-foot text-center">
                        <p><span class = "text-bold text-center">NOTE:&nbsp;</span>This is computer generated receipt and does not require physical signature.</p>
                        <div class = "invoice-btns">
                            <button type = "button" class = "invoice-btn" onclick="printInvoice()">
                                <span>
                                    <i class="fa-solid fa-print"></i>
                                </span>
                                <span>Print</span>
                            </button>

                            <a href="sales.php">
                            <button type = "button" class = "invoice-btn" >
                                <span>
                                    <i class="fa-solid fa-cancel"></i>
                                </span>
                                <span >Cancel</span>
                            </button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src = "print_order.js"></script>
    </body>
</html>