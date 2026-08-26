-- =====================================================================
-- DATABASE INTEGRITY & FINANCIAL HARDENING MIGRATION
-- Project: Web-Based Glamping and Wildlife Safari Trip Management System
-- Database: yala_safari
-- Date: 2026-08-26
-- =====================================================================

-- 1. Financial FK Cascade Deletion Protection (RESTRICT)
ALTER TABLE \payments\ DROP FOREIGN KEY \k_payments_booking\;
ALTER TABLE \payments\ ADD CONSTRAINT \k_payments_booking\ 
    FOREIGN KEY (\ooking_id\) REFERENCES \ookings\ (\id\) ON DELETE RESTRICT;

ALTER TABLE \invoices\ DROP FOREIGN KEY \k_invoices_booking\;
ALTER TABLE \invoices\ ADD CONSTRAINT \k_invoices_booking\ 
    FOREIGN KEY (\ooking_id\) REFERENCES \ookings\ (\id\) ON DELETE RESTRICT;

-- 2. Vehicle License Plate Uniqueness
ALTER TABLE \ehicles\ ADD UNIQUE KEY \uq_vehicles_license_plate\ (\license_plate\);

-- 3. Booking Stay Date Validation
ALTER TABLE \ookings\ ADD CONSTRAINT \chk_booking_dates\ CHECK (\check_in\ < \check_out\);

-- 4. Financial & Positive Amount Validation
ALTER TABLE \ookings\ ADD CONSTRAINT \chk_bookings_amounts\ 
    CHECK (\	otal_amount\ >= 0 AND \deposit_amount\ >= 0 AND \alance_amount\ >= 0);

ALTER TABLE \payments\ ADD CONSTRAINT \chk_payments_amount\ 
    CHECK (\mount\ > 0);

ALTER TABLE \invoices\ ADD CONSTRAINT \chk_invoices_amounts\ 
    CHECK (\	otal_amount\ >= 0 AND \	ax_amount\ >= 0);

-- 5. Seasonal Pricing Date Validation
ALTER TABLE \seasonal_pricing\ ADD CONSTRAINT \chk_seasonal_dates\ 
    CHECK (\start_date\ <= \end_date\);

-- 6. Index Improvements for Analytics & Dispatch
ALTER TABLE \payments\ ADD INDEX \idx_payments_date_status\ (\payment_date\, \status\);
ALTER TABLE \safaris\ ADD INDEX \idx_safaris_date_status\ (\safari_date\, \status\);
