<?php include("connection.php"); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
.cardBox {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    padding: 30px;
}

.card {
    background: #1d3557;
    color: #fff;
    border-radius: 20px;
    padding: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
}

.card:hover {
    background: #457b9d; /* Use the blue accent on hover */
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(69, 123, 157, 0.5); /* Blue shadow glow */
}

.card .icon {
    font-size: 2.7rem;
    color: #a8dadc; /* Light blue icon */
}

.card .info {
    display: flex;
    flex-direction: column;
}

.card .numbers {
    font-size: 2.4rem;
    font-weight: bold;
}

.card .cardName {
    font-size: 1rem;
    margin-top: 5px;
    color: #e0e0e0;
}

.card .icon {
    font-size: 2.7rem;
    color: #a8dadc;
}
</style>

<div class="cardBox">
    <div class="card">
        <div class="info">
            <?php
                $query = "SELECT * FROM tbl_patient";
                $result = mysqli_query($connection, $query);
                $patient_count = mysqli_num_rows($result);
            ?>
            <div class="numbers"><?php echo $patient_count; ?></div>
            <div class="cardName">Patients</div>
        </div>
        <div class="icon"><i class="fas fa-user-injured"></i></div>
    </div>

    <div class="card">
        <div class="info">
            <?php
                $query = "SELECT * FROM tbl_hospital";
                $result = mysqli_query($connection, $query);
                $hospital_count = mysqli_num_rows($result);
            ?>
            <div class="numbers"><?php echo $hospital_count; ?></div>
            <div class="cardName">Hospitals</div>
        </div>
        <div class="icon"><i class="fas fa-hospital"></i></div>
    </div>

    <div class="card">
        <div class="info">
            <?php
                $query = "SELECT * FROM tbl_appointment";
                $result = mysqli_query($connection, $query);
                $appointment_count = mysqli_num_rows($result);
            ?>
            <div class="numbers"><?php echo $appointment_count; ?></div>
            <div class="cardName">Appointments</div>
        </div>
        <div class="icon"><i class="fas fa-calendar-check"></i></div>
    </div>

    <div class="card">
        <div class="info">
            <?php
                $query = "SELECT * FROM tbl_test";
                $result = mysqli_query($connection, $query);
                $test_count = mysqli_num_rows($result);
            ?>
            <div class="numbers"><?php echo $test_count; ?></div>
            <div class="cardName">Covid Tests</div>
        </div>
        <div class="icon"><i class="fas fa-virus"></i></div>
    </div>
</div>
