<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Lost & Found Portal | NFC-IET Multan</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* PROFESSIONAL REPORT FORM */

#report {
    background: #f0f5f3 !important;
    padding: 55px 20px !important;
}

#report .report-heading {
    text-align: center !important;
    margin: 0 auto 28px !important;
}

#report .report-heading h2 {
    color: #123b52 !important;
    font-size: 30px !important;
    margin: 8px 0 !important;
}

#report .report-heading > p:last-child {
    color: #71818a !important;
    font-size: 14px !important;
}

#report .report-card {
    width: 100% !important;
    max-width: 850px !important;
    margin: 0 auto !important;
    padding: 34px !important;
    background: #fff !important;
    border: 1px solid #e1eae6 !important;
    border-radius: 16px !important;
    box-shadow: 0 12px 35px rgba(18,59,82,.09) !important;
    box-sizing: border-box !important;
}

#report .form-top {
    display: flex !important;
    align-items: center !important;
    gap: 15px !important;
    margin-bottom: 28px !important;
}

#report .form-icon {
    display: grid !important;
    place-items: center !important;
    width: 50px !important;
    height: 50px !important;
    flex-shrink: 0 !important;
    border-radius: 12px !important;
    background: #e5f2ee !important;
    color: #08745e !important;
    font-size: 27px !important;
}

#report .form-top h3 {
    margin: 0 0 7px !important;
    color: #123b52 !important;
    font-size: 21px !important;
}

#report .form-top p {
    margin: 0 !important;
    color: #75858c !important;
    font-size: 13px !important;
    line-height: 1.5 !important;
}

#report .report-form {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
    background: white !important;
    border: none !important;
    box-shadow: none !important;
}

#report .report-form h4 {
    color: #123b52 !important;
    font-size: 16px !important;
    margin: 22px 0 18px !important;
}

#report .report-form .form-group {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 9px !important;
    width: 100% !important;
    min-width: 0 !important;
    margin: 0 0 19px !important;
}

#report .report-form .form-group > label {
    display: block !important;
    color: #263e4d !important;
    font-size: 13px !important;
    font-weight: 600 !important;
}

#report .report-form .form-group > label span {
    color: #dc5555 !important;
}

#report .report-form .form-row {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 18px !important;
    width: 100% !important;
}

#report .report-form input:not([type="radio"]),
#report .report-form select,
#report .report-form textarea {
    width: 100% !important;
    min-width: 0 !important;
    padding: 12px 14px !important;
    border: 1px solid #d5e1dc !important;
    border-radius: 8px !important;
    background: #fff !important;
    color: #193e50 !important;
    font-family: Arial, sans-serif !important;
    font-size: 14px !important;
    box-sizing: border-box !important;
}

#report .report-form textarea {
    min-height: 110px !important;
    resize: vertical !important;
}

#report .report-form input:focus,
#report .report-form select:focus,
#report .report-form textarea:focus {
    outline: none !important;
    border-color: #168b68 !important;
    box-shadow: 0 0 0 3px rgba(22,139,104,.10) !important;
}

#report .report-types {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 14px !important;
}

#report .type-option {
    display: block !important;
    cursor: pointer !important;
}

#report .type-option input[type="radio"] {
    position: absolute !important;
    opacity: 0 !important;
    width: 1px !important;
    height: 1px !important;
}

#report .type-option span {
    display: block !important;
    padding: 17px 12px !important;
    text-align: center !important;
    background: #f7faf9 !important;
    border: 1px solid #dce7e4 !important;
    border-radius: 10px !important;
    color: #234657 !important;
    font-size: 14px !important;
    font-weight: 600 !important;
}

#report .type-option input:checked + span {
    background: #e7f5ef !important;
    border: 2px solid #168b68 !important;
    color: #07545a !important;
}

#report .type-option input:focus-visible + span {
    outline: 2px solid #168b68 !important;
}

#report .form-divider {
    height: 1px !important;
    background: #e8efec !important;
    margin: 25px 0 !important;
}

#report .field-help {
    color: #75858c !important;
    font-size: 12px !important;
}

#report .report-form button.submit-report {
    display: block !important;
    width: 100% !important;
    min-height: 51px !important;
    padding: 13px 20px !important;
    background: #07545a !important;
    color: #fff !important;
    border: none !important;
    border-radius: 9px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
}

#report .report-form button.submit-report:hover {
    background: #168b68 !important;
}

#report .form-note {
    margin: 17px 0 0 !important;
    text-align: center !important;
    color: #75858c !important;
    font-size: 12px !important;
}

@media (max-width: 600px) {
    #report {
        padding: 35px 12px !important;
    }

    #report .report-card {
        padding: 22px 17px !important;
    }

    #report .report-form .form-row,
    #report .report-types {
        grid-template-columns: 1fr !important;
    }

    #report .report-heading h2 {
        font-size: 25px !important;
    }
}
@media (max-width: 480px) {
    .lists .cards {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 15px;
    }

    .lists .cards article {
        width: 100%;
        min-width: 0;
    }

    .lists .cards article .picture {
        width: 100%;
    }
}
/* ITEM DETAILS POPUP */
.item-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.item-modal-content {
    background: #ffffff;
    color: #102d40;
    width: 100%;
    max-width: 500px;
    padding: 28px;
    border-radius: 16px;
    position: relative;
    max-height: 85vh;
    overflow-y: auto;
}

.close-modal {
    position: absolute;
    right: 15px;
    top: 10px;
    border: none;
    background: none;
    font-size: 30px;
    cursor: pointer;
    color: #102d40;
}

.item-modal-content h2 {
    margin-top: 10px;
    color: #07545a;
}

.item-modal-content p {
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.item-modal-content hr {
    border: 0;
    border-top: 1px solid #ddd;
    margin: 20px 0;
}
.success-message {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #e5f6ed;
    border: 1px solid #9ad8b5;
    color: #126b45;
    padding: 18px 22px;
    margin: 20px auto;
    max-width: 900px;
    border-radius: 12px;
}

.success-message span {
    font-size: 28px;
    font-weight: bold;
}

.success-message strong {
    font-size: 17px;
}

.success-message p {
    margin: 5px 0 0;
}
/* RESPONSIVE DESIGN */
@media (max-width: 768px) {

    .lists {
        grid-template-columns: 1fr;
    }

    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .search {
        flex-wrap: wrap;
        gap: 10px;
    }

    .search input,
    .search select,
    .search button {
        width: 100%;
        min-width: 0;
    }

    .report-card {
        width: 100%;
        padding: 18px;
    }

    .item-modal-content {
        padding: 20px;
    }
}

@media (max-width: 480px) {

    .cards {
        grid-template-columns: 1fr;
    }

    .item-modal {
        padding: 12px;
    }

}
</style>
</head>

<body>
    <?php if (isset($_GET['report']) && $_GET['report'] === 'success'): ?>
    <div class="success-message" id="successMessage">
        <span>✓</span>
        <div>
            <strong>Report Submitted Successfully!</strong>
            <p>Your item report has been saved successfully.</p>
        </div>
    </div>
<?php endif; ?>

<header class="topbar">
    <div class="university">
        <div class=f"logo">NFC</div>
        <div>
            <b>NFC-IET Multan</b>
            <small>Knowledge · Innovation · Excellence</small>
        </div>
    </div>

    <div class="portal">
        <span class="mark">⌕</span>
        <div>
            <b>Campus Lost & Found Portal</b>
            <small>Find · Report · Recover</small>
        </div>
    </div>

    <button class="menu" id="menu">☰</button>

    <nav id="nav">
        <a class="selected" href="#">⌂ Home</a>
        <a href="#browse">⌕ Browse Items</a>
        <a href="my_requests.php">My Requests</a>
        <a href="notifications.php">Notifications</a>
        <a href="my_claims.php">My Claims</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    <a href="admin_dashboard.php">Admin Dashboard</a>
<?php endif; ?>
        <a href="profile.php">My Profile</a>
    <span class="user-welcome">
        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
    </span>
    <a href="logout.php" class="logout-btn">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
<?php endif; ?>
     <a class="login" href="#login">Login / Sign Up</a>
    </nav>

    
</header>

<main>

<!-- HERO SECTION -->
<section class="hero">

    <div class="intro">
        <p class="eyebrow">NFC-IET MULTAN COMMUNITY</p>

        <h1>Lost Something<br>on Campus?</h1>

        <h2>We're Here to Help!</h2>

        <p>
            Report lost or found items, search for belongings,
            and get them back safely.
        </p>

        <a class="button" href="#browse">Get Started →</a>
    </div>

    <div class="campus" style="
        width:100%;
        height:480px;
        min-height:480px;
        overflow:hidden;
    ">
        <img
            src="assets/images/nfc-campus.jpg"
            alt="NFC Institute of Engineering and Technology Multan Campus"
            style="
                display:block;
                width:100%;
                height:100%;
                object-fit:cover;
                object-position:center;
            ">
    </div>

</section>

<!-- QUICK ACTIONS -->
<section class="actions">

    <a class="action-card" href="#browse">
        <i class="action-icon blue">⌕</i>
        <span>
            <b>Search Items</b>
            <small>Find lost or found items</small>
        </span>
        <strong class="arrow">›</strong>
    </a>

    <a class="action-card" href="#report">
        <i class="action-icon green">!</i>
        <span>
            <b>Report Lost Item</b>
            <small>Let us know what you lost</small>
        </span>
        <strong class="arrow">›</strong>
    </a>

    <a class="action-card" href="#report">
        <i class="action-icon navy">◇</i>
        <span>
            <b>Report Found Item</b>
            <small>Help someone get it back</small>
        </span>
        <strong class="arrow">›</strong>
    </a>

    <a class="action-card" href="#requests">
        <i class="action-icon green">✓</i>
        <span>
            <b>View Your Requests</b>
            <small>Track your claims</small>
        </span>
        <strong class="arrow">›</strong>
    </a>

</section>

<!-- SEARCH SECTION -->
<section class="search" id="browse">
    <span>⌕</span>

    <input
        type="text"
        id="query"
        placeholder="Search by item name (e.g. wallet, phone, bag...)">

    <select id="category">
        <option value="all">All Categories</option>
        <option value="Accessories">Accessories</option>
        <option value="Electronics">Electronics</option>
        <option value="Documents">Documents</option>
        <option value="Bags">Bags</option>
        <option value="Other">Other</option>
    </select>

    <select id="reportTypeFilter">
        <option value="all">Lost & Found</option>
        <option value="Lost">Lost Items</option>
        <option value="Found">Found Items</option>
    </select>
    <select id="locationFilter">
    <option value="all">All Locations</option>
</select>

    <button type="button" id="search">Search</button>
</section>
<!-- PROFESSIONAL REPORT FORM -->
<section class="report-section" id="report">

    <div class="report-heading">
        <p class="eyebrow">HELP YOUR CAMPUS COMMUNITY</p>
        <h2>Report an Item</h2>
        <p>Lost something or found something? Share the details below.</p>
    </div>

    <div class="report-card">

        <div class="form-top">
            <span class="form-icon">＋</span>

            <div>
                <h3>Submit an Item Report</h3>
                <p>
                    Provide accurate information to help reunite
                    belongings with their owners.
                </p>
            </div>
        </div>

        <form class="report-form" id="reportForm" action="submit_report.php" method="post" enctype="multipart/form-data">

            <!-- REPORT TYPE -->
            <div class="form-group">

                <label>Report Type <span>*</span></label>

                <div class="report-types">

                    <label class="type-option">
                        <input
                            type="radio"
                            name="reportType"
                            value="Lost"
                            required>
                        <span> I Lost an Item</span>
                    </label>

                    <label class="type-option">
                        <input
                            type="radio"
                            name="reportType"
                            value="Found"
                            required>
                        <span> I Found an Item</span>
                    </label>

                </div>
            </div>

            <div class="form-divider"></div>

            <!-- ITEM INFORMATION -->
            <h4>Item Information</h4>

            <div class="form-row">

                <div class="form-group">
                    <label for="itemName">
                        Item Title <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="itemName"
                        name="itemName"
                        placeholder="e.g. Black wallet"
                        required>
                </div>

                <div class="form-group">
                    <label for="itemCategory">
                        Category <span>*</span>
                    </label>

                    <select
                        id="itemCategory"
                        name="itemCategory"
                        required>

                        <option value="">Select category</option>
                        <option>Electronics</option>
                        <option>Accessories</option>
                        <option>Documents</option>
                        <option>Bags</option>
                        <option>Other</option>

                    </select>
                </div>

            </div>

            <div class="form-group">

                <label for="itemDescription">
                    Item Description <span>*</span>
                </label>

                <textarea
                    id="itemDescription"
                    name="itemDescription"
                    rows="4"
                    placeholder="Describe the item, its colour, brand or unique details..."
                    required></textarea>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="itemLocation">
                        Campus Location <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="itemLocation"
                        name="itemLocation"
                        placeholder="e.g. Library, Block B"
                        required>
                </div>

                <div class="form-group">
                    <label for="itemDate">
                        Date <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="itemDate"
                        name="itemDate"
                        required>
                </div>

            </div>

            <div class="form-divider"></div>

            <!-- CONTACT INFORMATION -->
            <h4>Contact Information</h4>

            <div class="form-row">

                <div class="form-group">
                    <label for="contactName">
                        Your Name <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="contactName"
                        name="contactName"
                        placeholder="Enter your name"
                        required>
                </div>

                <div class="form-group">
                    <label for="contactInfo">
                        Email or Phone <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="contactInfo"
                        name="contactInfo"
                        placeholder="Your email or phone number"
                        required>
                </div>

            </div>

            <!-- IMAGE UPLOAD -->
            <div class="form-group">

                <label for="itemImage">Upload Item Photograph</label>

                <input
                    type="file"
                    id="itemImage"
                    name="itemImage"
                    accept="image/*">

                <small class="field-help">
                    Optional: Upload a clear photograph of the item.
                </small>

            </div>

            <!-- SUBMIT -->
            <button type="submit" class="button submit-report">
                Submit Report →
            </button>

            <p class="form-note">
                🔒 Your information will be used for campus lost
                and found coordination.
            </p>

        </form>
    </div>

</section>

<!-- RECENT ITEMS -->
<?php
require_once "db.php";

$lostItems = mysqli_query(
    $conn,
    "SELECT * FROM reports
     WHERE report_type = 'Lost'
     AND moderation_status = 'Approved'
     ORDER BY created_at DESC
     LIMIT 6"
);

$foundItems = mysqli_query(
    $conn,
    "SELECT * FROM reports
     WHERE report_type = 'Found'
     AND moderation_status = 'Approved'
     ORDER BY created_at DESC
     LIMIT 6"
);
?>

<section class="lists">

    <!-- RECENT LOST ITEMS -->
    <div class="list">

        <div class="listhead">
            <b> Recent Lost Items</b>
            <a href="#browse">View All →</a>
        </div>

        <div class="cards">

            <?php if ($lostItems && mysqli_num_rows($lostItems) > 0): ?>

                <?php while ($item = mysqli_fetch_assoc($lostItems)): ?>

                    <article
                    data-id="<?php echo (int)$item['id']; ?>"
    data-name="<?php echo htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8'); ?>"
    data-category="<?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>"
    data-description="<?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?>"
    data-location="<?php echo htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8'); ?>"
    data-date="<?php echo htmlspecialchars($item['item_date'], ENT_QUOTES, 'UTF-8'); ?>"
    data-contact-name="<?php echo htmlspecialchars($item['contact_name'], ENT_QUOTES, 'UTF-8'); ?>"
    data-contact-info="<?php echo htmlspecialchars($item['contact_info'], ENT_QUOTES, 'UTF-8'); ?>"
    data-type="Lost"
    data-status="<?php echo htmlspecialchars($item['status'] ?? 'Pending', ENT_QUOTES, 'UTF-8'); ?>">
     
                        <div class="picture">

                            <?php if (!empty($item['item_image'])): ?>
                                <img
                                    src="<?php echo htmlspecialchars($item['item_image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="Lost item"
                                    style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                                📦
                            <?php endif; ?>

                            <label>Lost</label>
                        </div>

                        <b><?php echo htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8'); ?></b>

                        <small>⌖ <?php echo htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8'); ?></small>

                        <small>▦ <?php echo date("M j, Y", strtotime($item['item_date'])); ?></small>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No lost items reported yet.</p>

            <?php endif; ?>

        </div>
    </div>

<!-- RECENT FOUND ITEMS -->
<div class="list">

    <div class="listhead">
        <b>Recent Found Items</b>
        <a href="#browse">View All →</a>
    </div>

    <div class="cards">

        <?php if ($foundItems && mysqli_num_rows($foundItems) > 0): ?>

            <?php while ($item = mysqli_fetch_assoc($foundItems)): ?>

                <article
                    data-id="<?php echo (int)$item['id']; ?>"
                    data-name="<?php echo htmlspecialchars($item['item_name'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-category="<?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-description="<?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-location="<?php echo htmlspecialchars($item['location'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-date="<?php echo htmlspecialchars($item['item_date'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-contact-name="<?php echo htmlspecialchars($item['contact_name'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-contact-info="<?php echo htmlspecialchars($item['contact_info'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-type="Found"
                    data-status="<?php echo htmlspecialchars($item['status'] ?? 'Pending', ENT_QUOTES, 'UTF-8'); ?>"
                    data-image="<?php echo htmlspecialchars($item['item_image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="picture">

                        <?php if (!empty($item['item_image'])): ?>

                            <img
                                src="<?php echo htmlspecialchars($item['item_image'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="Found item"
                                style="width:100%;height:100%;object-fit:cover;">

                        <?php else: ?>
                            📦
                        <?php endif; ?>

                        <label class="found">Found</label>

                    </div>

                    <b>
                        <?php echo htmlspecialchars($item['item_name']); ?>
                    </b>

                    <small>
                        ⌖ <?php echo htmlspecialchars($item['location']); ?>
                    </small>

                    <small>
                        ▦ <?php echo date("M j, Y", strtotime($item['item_date'])); ?>
                    </small>

                    <?php if (isset($_SESSION['user_id'])): ?>

                        <a
                            href="submit_claim.php?id=<?php echo (int)$item['id']; ?>"
                            class="claim-button"
                            onclick="event.stopPropagation();"
                            style="display:block !important; padding:12px; margin-top:12px; background:#07545a; color:white; text-align:center; border-radius:7px; text-decoration:none; position:relative; z-index:10;">

                            Claim This Item

                        </a>

                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No found items reported yet.</p>

        <?php endif; ?>

    </div>
</div>

</section>

</main>

<!-- FOOTER -->
<footer id="contact">

    <b>NFC-IET Multan</b>

    <span>
        <strong>Campus Lost & Found Portal</strong>
        <small>© 2026. All rights reserved.</small>
    </span>

    <div>Privacy Policy | Terms & Conditions | Contact Us</div>

</footer>
<script>
console.log("HOMEPAGE SCRIPT TEST");
</script>

<script src="assets/js/app.js?v=4"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("itemModal");
    const closeButton = document.getElementById("closeModal");

    document.querySelectorAll(".cards article").forEach(card => {

        card.style.cursor = "pointer";

        card.addEventListener("click", function () {

            document.getElementById("modalName").textContent =
                card.dataset.name || "Unknown Item";

            document.getElementById("modalType").textContent =
                card.dataset.type || "";
            document.getElementById("modalStatus").textContent =
                card.dataset.status || "Pending";

            document.getElementById("statusItemId").value =
                card.dataset.id;

            document.getElementById("newStatus").value =
                card.dataset.status || "Pending";

            document.getElementById("modalCategory").textContent =
                card.dataset.category || "Not provided";

            document.getElementById("modalDescription").textContent =
                card.dataset.description || "Not provided";

            document.getElementById("modalLocation").textContent =
                card.dataset.location || "Not provided";

            document.getElementById("modalDate").textContent =
                card.dataset.date || "Not provided";

            document.getElementById("modalContactName").textContent =
                card.dataset.contactName || "Not provided";

            document.getElementById("modalContactInfo").textContent =
                card.dataset.contactInfo || "Not provided";

            modal.style.display = "flex";
        });

    });

    closeButton.addEventListener("click", function () {
        modal.style.display = "none";
    });

    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            modal.style.display = "none";
        }
    });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const reportOptions = document.querySelectorAll(
        'input[name="reportType"]'
    );

    const formHeading = document.querySelector(
        ".form-top h3"
    );

    reportOptions.forEach(function (option) {

        option.addEventListener("change", function () {

            if (this.value === "Lost") {
                formHeading.textContent = "Report Lost Item";
            }

            else if (this.value === "Found") {
                formHeading.textContent = "Report Found Item";
            }

        });

    });

});
</script>
<!-- ITEM DETAILS POPUP -->
<div id="itemModal" class="item-modal">
    <div class="item-modal-content">
        <button type="button" id="closeModal" class="close-modal">&times;</button>

        <h2 id="modalName">Item Name</h2>
        <span id="modalType"></span>
        <p><strong>Current Status:</strong> <span id="modalStatus">Pending</span></p>
        <form action="update_status.php" method="POST">
    <input type="hidden" name="item_id" id="statusItemId">

    <label for="newStatus"><strong>Update Status:</strong></label>

    <select name="status" id="newStatus" required>
        <option value="Pending">Pending</option>
        <option value="Resolved">Resolved</option>
        <option value="Returned">Returned</option>
    </select>

    <button type="submit">Save Status</button>
</form>

        <p><strong>Category:</strong> <span id="modalCategory"></span></p>
        <p><strong>Description:</strong> <span id="modalDescription"></span></p>
        <p><strong>Location:</strong> <span id="modalLocation"></span></p>
        <p><strong>Date:</strong> <span id="modalDate"></span></p>

        <hr>

        <h3>Contact Information</h3>
        <p><strong>Name:</strong> <span id="modalContactName"></span></p>
        <p><strong>Contact:</strong> <span id="modalContactInfo"></span></p>
    </div>
</div>

</body>
</html>