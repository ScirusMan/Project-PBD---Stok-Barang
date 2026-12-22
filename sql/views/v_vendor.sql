CREATE OR REPLACE VIEW v_vendor AS
SELECT
    idvendor,
    nama_vendor,
    badan_hukum,
    status
FROM vendor;