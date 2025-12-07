// Load products on page load
document.addEventListener("DOMContentLoaded", () => {
  loadProducts()
  updateCartCount()
  checkUserLogin()

  // Handle checkout form
  const checkoutForm = document.getElementById("checkoutForm")
  if (checkoutForm) {
    checkoutForm.addEventListener("submit", handleCheckout)
  }
})

// Load products via AJAX
function loadProducts() {
  fetch("../api/get_products.php")
    .then((response) => response.json())
    .then((products) => {
      const container = document.getElementById("products")
      if (container) {
        container.innerHTML = ""
        products.forEach((product) => {
          const card = createProductCard(product)
          container.appendChild(card)
        })
      }
    })
    .catch((error) => console.error("Error loading products:", error))
}

// Create product card
function createProductCard(product) {
  const card = document.createElement("div")
  card.className = "product-card"

  const pizzaEmojis = ["🍕", "🍝", "🧀", "🌶️"]
  const emoji = pizzaEmojis[Math.floor(Math.random() * pizzaEmojis.length)]

  card.innerHTML = `
        <div class="product-image">${emoji}</div>
        <div class="product-info">
            <h3>${product.name}</h3>
            <p>${product.description}</p>
            <div class="product-price">₱${Number.parseFloat(product.price).toFixed(2)}</div>
            <div class="quantity-input">
                <input type="number" id="qty-${product.id}" min="1" value="1" max="${product.quantity}">
                <button class="btn-primary btn-small" onclick="addToCart(${product.id})">Add to Cart</button>
            </div>
        </div>
    `

  return card
}

// Add to cart
function addToCart(productId) {
  const quantity = Number.parseInt(document.getElementById(`qty-${productId}`).value) || 1

  const formData = new FormData()
  formData.append("product_id", productId)
  formData.append("quantity", quantity)

  fetch("../api/add_to_cart.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert(data.message)
        updateCartCount()
      } else {
        alert(data.message)
      }
    })
    .catch((error) => console.error("Error adding to cart:", error))
}

// Update cart count
function updateCartCount() {
  fetch("../api/get_cart.php")
    .then((response) => response.json())
    .then((data) => {
      document.getElementById("cartCount").textContent = data.items.length
    })
    .catch((error) => console.error("Error updating cart count:", error))
}

// Open cart modal
document.getElementById("cartLink")?.addEventListener("click", (e) => {
  e.preventDefault()
  loadCart()
  document.getElementById("cartModal").style.display = "block"
})

// Open tracking modal
document.getElementById("trackOrderLink")?.addEventListener("click", (e) => {
  e.preventDefault()
  document.getElementById("trackingModal").style.display = "block"
  document.getElementById("trackingInfo").innerHTML = ""
})

// Load cart
function loadCart() {
  fetch("../api/get_cart.php")
    .then((response) => response.json())
    .then((data) => {
      const container = document.getElementById("cartItems")
      let html = ""
      let subtotal = 0

      if (data.items.length === 0) {
        html = "<p>Your cart is empty</p>"
      } else {
        data.items.forEach((item) => {
          const subtotalItem = item.price * item.quantity
          subtotal += subtotalItem
          html += `
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <h4>${item.name}</h4>
                                <p>Qty: ${item.quantity}</p>
                                <p class="cart-item-price">₱${Number.parseFloat(item.price).toFixed(2)} x ${item.quantity} = ₱${subtotalItem.toFixed(2)}</p>
                            </div>
                            <button class="btn-danger btn-small" onclick="removeFromCart(${item.id})">Remove</button>
                        </div>
                    `
        })
      }

      container.innerHTML = html
      document.getElementById("subtotal").textContent = "₱" + subtotal.toFixed(2)

      const deliveryFee = 50
      document.getElementById("deliveryFee").textContent = "₱" + deliveryFee.toFixed(2)
      document.getElementById("total").textContent = "₱" + (subtotal + deliveryFee).toFixed(2)
    })
    .catch((error) => console.error("Error loading cart:", error))
}

// Remove from cart
function removeFromCart(cartId) {
  const formData = new FormData()
  formData.append("cart_id", cartId)

  fetch("../api/remove_from_cart.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        loadCart()
        updateCartCount()
      }
    })
    .catch((error) => console.error("Error removing from cart:", error))
}

// Close cart modal
function closeCart() {
  document.getElementById("cartModal").style.display = "none"
}

// Proceed to checkout
function proceedToCheckout() {
  fetch("../api/get_cart.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.items.length === 0) {
        alert("Your cart is empty")
        return
      }

      closeCart()
      document.getElementById("checkoutModal").style.display = "block"
    })
}

// Handle checkout
function handleCheckout(e) {
  e.preventDefault()

  const address = document.getElementById("deliveryAddress").value
  const notes = document.getElementById("orderNotes").value
  const paymentMethod = document.getElementById("paymentMethod").value
  const deliveryFee = 50

  const formData = new FormData()
  formData.append("address", address)
  formData.append("notes", notes)
  formData.append("payment_method", paymentMethod)
  formData.append("delivery_fee", deliveryFee)

  fetch("../api/checkout.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert("Order placed successfully! Your Order ID is: " + data.order_id)
        closeCheckout()
        loadProducts()
        updateCartCount()
      } else {
        alert(data.message)
      }
    })
    .catch((error) => console.error("Error during checkout:", error))
}

// Close checkout modal
function closeCheckout() {
  document.getElementById("checkoutModal").style.display = "none"
  document.getElementById("checkoutForm").reset()
}

// Search for tracking order
function searchTrackingOrder() {
  const orderId = document.getElementById("trackOrderId").value

  if (!orderId) {
    alert("Please enter an Order ID")
    return
  }

  const formData = new FormData()
  formData.append("order_id", orderId)

  fetch("../api/track_order.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        displayTrackingInfo(data)
      } else {
        alert(data.message)
      }
    })
    .catch((error) => console.error("Error tracking order:", error))
}

// Display tracking information
function displayTrackingInfo(data) {
  const order = data.order
  const tracking = data.tracking
  const timeline = data.status_timeline

  let html = `
    <div class="tracking-container">
      <div class="order-details">
        <h3>Order #${order.id}</h3>
        <p><strong>Customer:</strong> ${order.customer_name}</p>
        <p><strong>Phone:</strong> ${order.phone}</p>
        <p><strong>Delivery Address:</strong> ${order.address}</p>
        <p><strong>Total Amount:</strong> ₱${Number.parseFloat(order.total_amount).toFixed(2)}</p>
        <p><strong>Payment Method:</strong> ${order.payment_method.toUpperCase()}</p>
      </div>

      <div class="order-items">
        <h4>Order Items:</h4>
        <ul>
  `

  data.items.forEach((item) => {
    html += `<li>${item.name} x ${item.quantity} - ₱${Number.parseFloat(item.price).toFixed(2)}</li>`
  })

  html += `
        </ul>
      </div>

      <div class="status-timeline">
        <h4>Order Status</h4>
        <div class="timeline">
          <div class="timeline-item ${timeline.pending ? "completed" : ""}">
            <div class="timeline-dot"></div>
            <div class="timeline-label">Order Placed</div>
          </div>
          <div class="timeline-item ${timeline.confirmed ? "completed" : ""}">
            <div class="timeline-dot"></div>
            <div class="timeline-label">Confirmed</div>
          </div>
          <div class="timeline-item ${timeline.preparing ? "completed" : ""}">
            <div class="timeline-dot"></div>
            <div class="timeline-label">Preparing</div>
          </div>
          <div class="timeline-item ${timeline.ready ? "completed" : ""}">
            <div class="timeline-dot"></div>
            <div class="timeline-label">Ready</div>
          </div>
          <div class="timeline-item ${timeline.out_for_delivery ? "completed" : ""}">
            <div class="timeline-dot"></div>
            <div class="timeline-label">Out for Delivery</div>
          </div>
          <div class="timeline-item ${timeline.delivered ? "completed" : ""}">
            <div class="timeline-dot"></div>
            <div class="timeline-label">Delivered</div>
          </div>
        </div>
      </div>
  `

  if (tracking && tracking.rider_name) {
    html += `
      <div class="rider-info">
        <h4>Rider Information</h4>
        <p><strong>Rider Name:</strong> ${tracking.rider_name}</p>
        <p><strong>Phone:</strong> ${tracking.rider_phone}</p>
        <p><strong>Bike Plate:</strong> ${tracking.bike_plate}</p>
        <p><strong>Current Location:</strong> ${tracking.current_location || "N/A"}</p>
        <p><strong>Estimated Delivery Time:</strong> ${tracking.estimated_delivery_time || "Not set"}</p>
      </div>
    `
  }

  html += `</div>`

  document.getElementById("trackingInfo").innerHTML = html
}

// Close tracking modal
function closeTracking() {
  document.getElementById("trackingModal").style.display = "none"
  document.getElementById("trackOrderId").value = ""
}

// Check user login status
function checkUserLogin() {
  fetch("../api/check_login.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.logged_in) {
        document.getElementById("userMenu").style.display = "flex"
        document.getElementById("guestMenu").style.display = "none"
        document.getElementById("userName").textContent = data.user_name
      } else {
        document.getElementById("userMenu").style.display = "none"
        document.getElementById("guestMenu").style.display = "flex"
      }
    })
    .catch((error) => console.log("User not logged in"))
}

// Close modals on outside click
window.onclick = (event) => {
  const cartModal = document.getElementById("cartModal")
  const checkoutModal = document.getElementById("checkoutModal")
  const trackingModal = document.getElementById("trackingModal")

  if (event.target === cartModal) {
    cartModal.style.display = "none"
  }
  if (event.target === checkoutModal) {
    checkoutModal.style.display = "none"
  }
  if (event.target === trackingModal) {
    trackingModal.style.display = "none"
  }
}

/* =========================
   Auto-sync tracking info
   ========================= */
setInterval(() => {
  const trackingModal = document.getElementById("trackingModal")
  const orderIdInput = document.getElementById("trackOrderId")
  if (trackingModal && trackingModal.style.display === "block" && orderIdInput.value) {
    const orderId = orderIdInput.value
    const formData = new FormData()
    formData.append("order_id", orderId)

    fetch("../api/track_order.php", {
      method: "POST",
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          displayTrackingInfo(data) // Update timeline with latest admin status
        }
      })
      .catch(error => console.error("Error auto-updating tracking:", error))
  }
}, 10000) // every 10 seconds
