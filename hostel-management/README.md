# Hostel Management System

A complete PHP + MySQL hostel management system.

## 🚀 SUPER EASY SETUP (3 Steps!)

### Step 1: Start XAMPP
1. Open **XAMPP Control Panel**
2. Click **Start** on **Apache** (should turn green)
3. Click **Start** on **MySQL** (should turn green)

### Step 2: Create Database
1. Open your browser
2. Go to: **http://localhost/phpmyadmin**
3. Click **"New"** on the left sidebar
4. Database name: **hostel_db**
5. Click **Create**
6. Click on **hostel_db** in the sidebar
7. Click **Import** tab at the top
8. Click **Choose File** → select the `database.sql` file from this folder
9. Click **Go** at the bottom

### Step 3: Copy Files to XAMPP
1. Copy this entire **hostel** folder
2. Paste it into: **C:\xampp\htdocs\**

So it looks like: `C:\xampp\htdocs\hostel\`

### ✅ Done! Open Your Site:

- **Your Website:** http://localhost/hostel/
- **Admin Panel:** http://localhost/hostel/admin/
- **Admin Password:** `admin123`

---

## 📁 File Structure

```
hostel/
├── index.php              ← Homepage
├── register.php           ← Tenant registration
├── login.php              ← Tenant login
├── logout.php             ← Tenant logout
├── dashboard.php          ← Tenant dashboard
├── database.sql           ← Database setup file
│
├── includes/
│   ├── config.php         ← Database connection
│   ├── header.php         ← Common header
│   └── footer.php         ← Common footer
│
└── admin/
    ├── index.php          ← Admin login
    ├── dashboard.php      ← Admin dashboard
    ├── tenants.php        ← Manage tenants
    ├── payments.php       ← Payment records
    ├── rooms.php          ← Room management
    ├── settings.php       ← Site settings
    ├── header.php         ← Admin header
    ├── footer.php         ← Admin footer
    └── logout.php         ← Admin logout
```

---

## 🔑 Features

### For Tenants:
- Register with room selection
- Islamic background questions
- View their room(s) and payment status
- Pay online with Paystack (if enabled)
- View payment history

### For Admin:
- Dashboard with overview stats
- Approve/reject tenant applications
- View tenant Islamic background info
- Manage all 8 rooms
- Create and track payments
- Mark payments as paid (cash)
- Edit hostel name, address, contact info
- Change monthly/weekly rates
- Add Paystack API keys
- Change admin password

---

## 💰 Paystack Setup (Optional)

1. Create account at https://paystack.com
2. Go to Settings → API Keys & Webhooks
3. Copy your Public Key and Secret Key
4. Go to Admin → Settings → Paystack Integration
5. Paste your keys and save

Now tenants can pay online!

---

## ❓ Troubleshooting

**"Database connection failed"**
- Make sure MySQL is running in XAMPP
- Make sure database is named `hostel_db`

**"Page not found"**
- Make sure files are in `C:\xampp\htdocs\hostel\`
- Make sure Apache is running in XAMPP

**Forgot admin password?**
- Open phpMyAdmin → hostel_db → settings table
- Edit the `admin_password` field

---

## 📞 Support

Made with ❤️ for your dad's hostel business!
