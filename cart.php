<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Your Cart - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="background">
  <nav>
    <div class="flex justify-evenly p-6">
      <div class="text-white">
        <a href="./index.html" class="hover:underline">Home</a>
      </div>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <p class="text-white text-xl font-bold">The Silver Platter</p>
      </div>
      <?php if (isLoggedIn()): ?>
        <div class="text-white">
          <span class="mr-4">Welcome,
            <?php echo htmlspecialchars(getUserName()); ?>!
          </span>
        </div>
        <div class="text-white border-2 border-white rounded-full h-10 w-30 text-center pt-1">
          <a href="auth/logout.php">Logout</a>
        </div>
      <?php else: ?>
        <div class="text-white border-2 border-white rounded-full h-10 w-30 text-center pt-1">
          <a href="./login.html">Login</a>
        </div>
      <?php endif; ?>
    </div>
  </nav>
  <hr class="border-1 border-white" />
  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
    <p class="extra text-center text-2xl text-white font-bold pt-4">
      Your Cart
    </p>
    <?php if (!isLoggedIn()): ?>
      <div class="text-center text-white mt-10">
        <p class="text-xl mb-4">Please login to view your cart</p>
        <a href="./loginpage.php" class="bg-[#baa383] px-6 py-2 rounded-full hover:bg-[#9a8a63] inline-block">
          Go to Login
        </a>
      </div>
    <?php else: ?>
      <div id="cart-container" class="mt-6">
        <p class="text-white text-center">Loading cart...</p>
      </div>
    <?php endif; ?>
  </div>

  <script>
    <?php if (isLoggedIn()): ?>
      // Load cart items
      function loadCart() {
        console.log('Loading cart...');
        const container = document.getElementById('cart-container');
        
        fetch('api/get_cart.php')
          .then(response => {
             console.log('Response status:', response.status);
             return response.text().then(text => { // Get text first to debug invalid JSON
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Invalid JSON:', text);
                    throw new Error('Server returned invalid JSON: ' + text.substring(0, 100));
                }
             });
          })
          .then(data => {
            console.log('Cart data:', data);
            
            if (!data.success) {
               container.innerHTML = `<p class="text-red-400 text-center">Error: ${data.message}</p>`;
               return;
            }

            if (data.items.length === 0) {
              container.innerHTML = `
                <div class="text-center text-white">
                  <p class="text-xl mb-4">Your cart is empty</p>
                  <a href="./menu.php" class="bg-[#baa383] px-6 py-2 rounded-full hover:bg-[#9a8a63] inline-block">
                    Browse Menu
                  </a>
                </div>
              `;
              return;
            }

            let html = `
              <div class="text-white mb-4">
                <p class="text-lg">Customer: <span class="font-bold"><?php echo htmlspecialchars(getUserName()); ?></span></p>
              </div>
              <div class="overflow-x-auto">
                <table class="text-white border-1 w-full">
                  <thead>
                    <tr class="bg-gray-700">
                      <th class="border-1 p-3 text-center">SL</th>
                      <th class="border-1 p-3 text-center">Food Item</th>
                      <th class="border-1 p-3 text-center">Price</th>
                      <th class="border-1 p-3 text-center">Quantity</th>
                      <th class="border-1 p-3 text-center">Preferences</th>
                      <th class="border-1 p-3 text-center">Total</th>
                      <th class="border-1 p-3 text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
            `;

            data.items.forEach((item, index) => {
              html += `
                <tr class="hover:bg-gray-500">
                  <td class="border-1 p-3 text-center">${index + 1}</td>
                  <td class="border-1 p-3 text-center">${item.name}</td>
                  <td class="border-1 p-3 text-center">${item.price.toFixed(2)} Taka</td>
                  <td class="border-1 p-3 text-center">${item.quantity}</td>
                  <td class="border-1 p-3 text-center">${item.preferences || 'None'}</td>
                  <td class="border-1 p-3 text-center">${item.item_total.toFixed(2)} Taka</td>
                  <td class="border-1 p-3 text-center">
                    <button onclick="removeFromCart(${item.cart_id})" class="text-red-400 hover:text-red-600 cursor-pointer">
                      <i class="fa-solid fa-trash"></i> Remove
                    </button>
                  </td>
                </tr>
              `;
            });

            html += `
                  </tbody>
                  <tfoot>
                    <tr class="bg-gray-700 font-bold">
                      <td colspan="5" class="border-1 p-3 text-right">Grand Total:</td>
                      <td class="border-1 p-3 text-center">${data.total.toFixed(2)} Taka</td>
                      <td class="border-1 p-3 text-center"></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
              <div class="text-center mt-6">
                <!-- Checkout Form -->
                <div class="mb-4">
                  <label class="text-white mr-4">Delivery Method:</label>
                  <select id="deliveryMethod" class="text-black p-2 rounded" onchange="toggleAddress()">
                    <option value="pickup">Pickup</option>
                    <option value="home_delivery">Home Delivery</option>
                  </select>
                </div>
                <div class="mb-4">
                  <label class="text-white mr-4">Payment Method:</label>
                  <select id="paymentMethod" class="text-black p-2 rounded">
                    <option value="onsite">On-site Payment</option>
                    <option value="online">Online Payment</option>
                  </select>
                </div>
                <div class="mb-4 text-left max-w-md mx-auto">
                  <label class="text-white block mb-2">Delivery Address:</label>
                  <textarea id="deliveryAddress" class="text-white w-full p-2 rounded" placeholder="Enter delivery address"></textarea>
                </div>
                <div class="mb-4 text-left max-w-md mx-auto">
                  <label class="text-white block mb-2">Phone Number:</label>
                  <input type="text" id="phoneNumber" class="text-black w-full p-2 rounded" placeholder="Enter phone number">
                </div>
                <button onclick="proceedToCheckout()" class="bg-[#baa383] text-white px-8 py-3 rounded-full hover:bg-[#9a8a63] font-bold">
                  Proceed to Checkout
                </button>
              </div>
            `;

            container.innerHTML = html;
            toggleAddress(); // Initialize address based on default selection
          })
          .catch(error => {
            console.error('Error:', error);
            container.innerHTML = `<p class="text-red-400 text-center">Error loading cart: ${error.message}</p>`;
          });
      }

      function removeFromCart(cartId) {
        if (!confirm('Are you sure you want to remove this item from cart?')) {
          return;
        }

        fetch('api/remove_from_cart.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `cart_id=${cartId}`
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              loadCart(); // Reload cart
            } else {
              alert(data.message);
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Error removing item. Please try again.');
          });
      }

      function proceedToCheckout() {
        const deliveryMethod = document.getElementById('deliveryMethod').value;
        const paymentMethod = document.getElementById('paymentMethod').value;
        const deliveryAddress = document.getElementById('deliveryAddress').value;
        const phoneNumber = document.getElementById('phoneNumber').value;

        if (deliveryMethod === 'home_delivery' && (!deliveryAddress || !phoneNumber)) {
          alert('Please provide delivery address and phone number for home delivery');
          return;
        }

        if (paymentMethod === 'online') {
          // Show payment modal
          showPaymentModal(deliveryMethod, deliveryAddress, phoneNumber);
        } else {
          // Direct checkout for onsite payment
          createOrder(deliveryMethod, paymentMethod, deliveryAddress, phoneNumber);
        }
      }

      function showPaymentModal(deliveryMethod, deliveryAddress, phoneNumber) {
        // Get total amount
        fetch('api/get_cart.php')
          .then(response => response.json())
          .then(data => {
            if (!data.success || data.items.length === 0) {
              alert('Your cart is empty');
              return;
            }

            const totalAmount = data.total;

            // Create modal HTML
            const modalHTML = `
              <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4">
                <div class="bg-gray-800 text-white rounded-lg max-w-sm w-full max-h-[90vh] overflow-y-auto">
                  <div class="p-6">
                    <h2 class="text-2xl font-bold mb-4">Payment Method</h2>
                    <p class="mb-4">Total Amount: <strong>${totalAmount.toFixed(2)} Taka</strong></p>
                    
                    <div class="mb-4">
                      <label class="block mb-2">Select Payment Method:</label>
                      <select id="paymentType" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600">
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="visa">Visa Card</option>
                      </select>
                    </div>
                    
                    <div id="paymentForm">
                      <!-- Payment form will be inserted here -->
                    </div>
                    
                    <div class="flex justify-end mt-4 gap-2">
                      <button onclick="closePaymentModal()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Cancel</button>
                    </div>
                  </div>
                </div>
              </div>
            `;

            document.body.insertAdjacentHTML('beforeend', modalHTML);

            // Load payment form based on selection
            document.getElementById('paymentType').addEventListener('change', function () {
              loadPaymentForm(this.value, totalAmount, deliveryMethod, deliveryAddress, phoneNumber);
            });

            // Load initial form
            loadPaymentForm('bkash', totalAmount, deliveryMethod, deliveryAddress, phoneNumber);
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Error loading cart. Please try again.');
          });
      }

      function loadPaymentForm(paymentType, totalAmount, deliveryMethod, deliveryAddress, phoneNumber) {
        const formDiv = document.getElementById('paymentForm');

        if (paymentType === 'bkash' || paymentType === 'nagad') {
          const paymentProvider = paymentType === 'bkash' ? 'bKash' : 'Nagad';
          const dummyNumber = paymentType === 'bkash' ? '01700000001' : '01800000001';
          
          formDiv.innerHTML = `
            <div class="bg-blue-900 p-4 rounded mb-4 text-sm">
              <p class="mb-2"><strong>How to Pay with ${paymentProvider}:</strong></p>
              <ol class="list-decimal list-inside space-y-1 text-xs">
                <li>Go to your ${paymentProvider} app or dial *${paymentType === 'bkash' ? '16' : '16'}# to access ${paymentProvider}</li>
                <li>Select "Send Money" option</li>
                <li>Enter merchant number: <strong>${dummyNumber}</strong></li>
                <li>Enter amount: <strong>${totalAmount.toFixed(2)} Taka</strong></li>
                <li>Complete the transaction and note down your <strong>Transaction ID</strong></li>
                <li>Enter your ${paymentProvider} number and Transaction ID below</li>
              </ol>
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">Merchant ${paymentProvider} Number:</label>
              <input type="text" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" value="${dummyNumber}" readonly>
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">Your ${paymentProvider} Number:</label>
              <input type="text" id="paymentNumber" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" placeholder="01XXXXXXXXX" maxlength="11" required>
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">Amount to Send:</label>
              <input type="number" id="paymentAmount" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" value="${totalAmount.toFixed(2)}" readonly>
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">Transaction ID:</label>
              <input type="text" id="paymentCode" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" placeholder="Enter your Transaction ID (e.g., ABC123456)" required>
            </div>
            <button onclick="processPayment('${paymentType}', ${totalAmount}, '${deliveryMethod}')" class="bg-[#baa383] text-white px-6 py-2 rounded hover:bg-[#9a8a63] w-full">
              Complete Payment
            </button>
          `;
        } else if (paymentType === 'visa') {
          formDiv.innerHTML = `
            <div class="bg-blue-900 p-4 rounded mb-4 text-sm">
              <p class="mb-2"><strong>Visa Card Payment:</strong></p>
              <p class="text-xs">For testing: Use any 16-digit number, any future date, and any 3-digit CVC.</p>
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">Card Number:</label>
              <input type="text" id="cardNumber" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" placeholder="1234 5678 9012 3456" maxlength="19" required oninput="formatCardNumber(this)">
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">CVV:</label>
              <input type="text" id="cardCVV" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" placeholder="123" maxlength="3" required>
            </div>
            <div class="mb-4">
              <label class="block mb-2 text-sm">Amount:</label>
              <input type="number" id="paymentAmount" class="text-white bg-gray-700 w-full p-2 rounded border border-gray-600" value="${totalAmount.toFixed(2)}" readonly>
            </div>
            <button onclick="processPayment('${paymentType}', ${totalAmount}, '${deliveryMethod}')" class="bg-[#baa383] text-white px-6 py-2 rounded hover:bg-[#9a8a63] w-full">
              Complete Payment
            </button>
          `;
        }
      }

      function processPayment(paymentType, totalAmount, deliveryMethod) {
        let paymentNumber, paymentCode, cardNumber, cardCVV;

        // Get address and phone from the main form
        const deliveryAddress = document.getElementById('deliveryAddress').value;
        const phoneNumber = document.getElementById('phoneNumber').value;

        if (paymentType === 'bkash' || paymentType === 'nagad') {
          paymentNumber = document.getElementById('paymentNumber').value;
          paymentCode = document.getElementById('paymentCode').value;

          if (!paymentNumber || !paymentCode) {
            alert('Please fill all fields');
            return;
          }

          if (paymentNumber.length !== 11) {
            alert('Please enter a valid 11-digit number');
            return;
          }
        } else if (paymentType === 'visa') {
          cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
          cardCVV = document.getElementById('cardCVV').value;

          if (!cardNumber || !cardCVV) {
            alert('Please fill all fields');
            return;
          }

          if (cardNumber.length !== 16) {
            alert('Please enter a valid 16-digit card number');
            return;
          }

          if (cardCVV.length !== 3) {
            alert('Please enter a valid 3-digit CVV');
            return;
          }
        }

        // Show processing message
        const formDiv = document.getElementById('paymentForm');
        formDiv.innerHTML = '<p class="text-center">Processing payment...</p>';

        // Simulate payment processing (demo)
        setTimeout(() => {
          // Create order with payment details
          const formData = new FormData();
          formData.append('delivery_method', deliveryMethod);
          formData.append('delivery_address', deliveryAddress);
          formData.append('phone_number', phoneNumber);
          formData.append('payment_method', 'online');
          formData.append('payment_type', paymentType);
          if (paymentType === 'bkash' || paymentType === 'nagad') {
            formData.append('payment_number', paymentNumber);
            formData.append('payment_code', paymentCode);
          } else {
            formData.append('card_number', cardNumber);
            formData.append('card_cvv', cardCVV);
          }

          fetch('api/create_order.php', {
            method: 'POST',
            body: formData
          })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                // Update payment status to completed
                const paymentFormData = new FormData();
                paymentFormData.append('order_id', data.order_id);
                paymentFormData.append('payment_type', paymentType);

                fetch('api/process_online_payment.php', {
                  method: 'POST',
                  body: paymentFormData
                })
                  .then(response => response.json())
                  .then(paymentData => {
                    if (paymentData.success) {
                      closePaymentModal();
                      alert('Payment completed successfully! Order ID: ' + data.order_id);
                      window.location.href = 'order_tracking.php?order_id=' + data.order_id;
                    } else {
                      alert('Payment processed but status update failed: ' + paymentData.message);
                      closePaymentModal();
                      window.location.href = 'order_tracking.php?order_id=' + data.order_id;
                    }
                  })
                  .catch(error => {
                    console.error('Payment status update error:', error);
                    alert('Order created but payment status update failed. Order ID: ' + data.order_id);
                    closePaymentModal();
                    window.location.href = 'order_tracking.php?order_id=' + data.order_id;
                  });
              } else {
                alert(data.message);
                closePaymentModal();
              }
            })
            .catch(error => {
              console.error('Error:', error);
              alert('Error processing payment. Please try again.');
              closePaymentModal();
            });
        }, 2000); // 2 second delay for demo
      }

      function toggleAddress() {
        const deliveryMethod = document.getElementById('deliveryMethod').value;
        const addressField = document.getElementById('deliveryAddress');
        
        if (deliveryMethod === 'pickup') {
          addressField.value = 'H-23, Road-12, Sector-12, Uttara, Dhaka';
        } else {
          if (addressField.value === 'H-23, Road-12, Sector-12, Uttara, Dhaka') {
            addressField.value = '';
          }
        }
      }

      function closePaymentModal() {
        const modal = document.getElementById('paymentModal');
        if (modal) {
          modal.remove();
        }
      }

      function formatCardNumber(input) {
        let value = input.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        input.value = formattedValue;
      }

      function createOrder(deliveryMethod, paymentMethod, deliveryAddress, phoneNumber) {
        const formData = new FormData();
        formData.append('delivery_method', deliveryMethod);
        formData.append('delivery_address', deliveryAddress);
        formData.append('phone_number', phoneNumber);
        formData.append('payment_method', paymentMethod);

        fetch('api/create_order.php', {
          method: 'POST',
          body: formData
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert('Order placed successfully! Order ID: ' + data.order_id);
              window.location.href = 'order_tracking.php?order_id=' + data.order_id;
            } else {
              alert(data.message);
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Error placing order. Please try again.');
          });
      }

      // Load cart on page load
      loadCart();
    <?php endif; ?>
  </script>
</body>

</html>