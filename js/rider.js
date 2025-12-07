// Rider Dashboard JavaScript
document.addEventListener("DOMContentLoaded", () => {
  loadRiderInfo()
  loadAssignedOrders()
  setInterval(loadAssignedOrders, 30000) // Refresh every 30 seconds
})

function loadRiderInfo() {
  fetch("../api/get_rider_info.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        document.getElementById("riderName").textContent = data.rider.name
        document.getElementById("totalDeliveries").textContent = data.rider.total_deliveries
        document.getElementById("riderRating").textContent = data.rider.rating || "No ratings yet"
        document.getElementById("riderStatus").textContent =
          data.rider.status.charAt(0).toUpperCase() + data.rider.status.slice(1)
      }
    })
    .catch((error) => console.error("Error loading rider info:", error))
}

function loadAssignedOrders() {
  fetch("../api/get_assigned_orders.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        displayAssignedOrders(data.orders)
      }
    })
    .catch((error) => console.error("Error loading orders:", error))
}

function displayAssignedOrders(orders) {
  const container = document.getElementById("assignedOrders")
  let html = ""

  if (orders.length === 0) {
    html = "<p>No assigned orders at the moment</p>"
  } else {
    orders.forEach((order) => {
      html += `
        <div class="order-card">
          <div class="order-header">
            <h4>Order #${order.id}</h4>
            <span class="badge badge-${order.status}">${order.status.replace(/_/g, " ").toUpperCase()}</span>
          </div>
          <p><strong>Customer:</strong> ${order.customer_name}</p>
          <p><strong>Phone:</strong> ${order.phone}</p>
          <p><strong>Address:</strong> ${order.address}</p>
          <p><strong>Amount:</strong> ₱${Number.parseFloat(order.total_amount).toFixed(2)}</p>
          <div class="order-actions">
            <button class="btn-info btn-small" onclick="updateOrderStatus(${order.id}, 'ready')">Mark Ready</button>
            <button class="btn-primary btn-small" onclick="updateOrderStatus(${order.id}, 'out_for_delivery')">Start Delivery</button>
            <button class="btn-success btn-small" onclick="updateOrderStatus(${order.id}, 'delivered')">Mark Delivered</button>
          </div>
        </div>
      `
    })
  }

  container.innerHTML = html
}

function updateOrderStatus(orderId, newStatus) {
  const formData = new FormData()
  formData.append("order_id", orderId)
  formData.append("status", newStatus)

  fetch("../api/update_order_status.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert("Order status updated!")
        loadAssignedOrders()
      } else {
        alert(data.message)
      }
    })
    .catch((error) => console.error("Error updating status:", error))
}

function changeStatus(status) {
  const formData = new FormData()
  formData.append("status", status)

  fetch("../api/update_rider_status.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert(data.message)
        loadRiderInfo()
      }
    })
    .catch((error) => console.error("Error updating rider status:", error))
}
