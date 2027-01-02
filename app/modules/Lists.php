<?php
// require_once __DIR__ . '/../core/conn.php';

class Lists
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    // States 
    public function getStates()
    {
        $sql = "SELECT state_name as name, state_id as id FROM states";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // LGAS 
    public function getLgas($state = null)
    {
        $params = '';
        if ($state) {
            $params = "WHERE state_id = :state";
        }
        $sql = "SELECT lga_id as id, lga_name as name, state_id FROM lga " . $params;
        $stmt = $this->conn->prepare($sql);
        if ($state) {
            $stmt->bindParam(':state', $state);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Polling Units 
    public function getPollingUnits($ward = null)
    {
        $sql = "SELECT polling_unit_id as id, polling_unit_name as name, lga_id as lga_id FROM polling_unit WHERE ward_id = :ward";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':ward', $ward);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // WARDS 
    public function getWards($lga = null)
    {
        $sql = "SELECT ward_id as id, ward_name as name, lga_id as lga_id FROM ward WHERE lga_id = :lga";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':lga', $lga);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getParty($party = null)
    {
        $param = '';
        if (!empty($party)) {
            $param = "WHERE partyid = :party";
        }
        $sql = "SELECT * FROM party " . $param;
        $stmt = $this->conn->prepare($sql);
        if ($party) {
            $stmt->bindParam(':party', $party);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

class Elections
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function getresultsbyPU($pu_id)
    {
        $sql = "SELECT pur.result_id , pur.polling_unit_uniqueid  as pu_id, pur.party_abbreviation as party, pur.party_score as votes FROM announced_pu_results as pur WHERE pur.polling_unit_uniqueid = :pu_id";
        // $sql = "SELECT * FROM announced_pu_results WHERE polling_unit_uniqueid = :pu_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':pu_id', $pu_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getPUresults($lga)
    {
        $sql = "SELECT 
            pur.party_abbreviation AS party,
            SUM(pur.party_score) AS votes, 
            lga.lga_name,
            lga.lga_id
            FROM lga
            JOIN polling_unit pu ON pu.lga_id = lga.lga_id
            JOIN announced_pu_results pur ON pu.uniqueid = pur.polling_unit_uniqueid
            WHERE lga.lga_id = :lga
            GROUP BY pur.party_abbreviation, lga.lga_name, lga.lga_id
            ORDER BY votes DESC;
            ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':lga', $lga);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function uploadResults(int $pu, array $records): array
    {
        $sql = "SELECT polling_unit_id FROM polling_unit WHERE polling_unit_id = :pu";
        $stm = $this->conn->prepare($sql);
        $stm->execute([':pu' => $pu]);

        if (!$stm->fetch()) {
            return [
                'status' => false,
                'message' => 'Polling Unit not found'
            ];
        }

        $checkSql  = "SELECT 1 FROM announced_pu_results 
                  WHERE polling_unit_uniqueid = :pu_id AND party_abbreviation = :party";

        $updateSql = "UPDATE announced_pu_results 
                  SET party_score = :score, entered_by_user = :user, date_entered = NOW(), user_ip_address = :ip
                  WHERE polling_unit_uniqueid = :pu_id AND party_abbreviation = :party";

        $insertSql = "INSERT INTO announced_pu_results 
                  (polling_unit_uniqueid, party_abbreviation, party_score, entered_by_user, date_entered, user_ip_address) 
                  VALUES (:pu_id, :party, :score, :user, NOW(), :ip)";

        try {
            $this->conn->beginTransaction();

            $user = 'Solomon Ijiryila';
            $ip   = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

            $checkStmt  = $this->conn->prepare($checkSql);
            $updateStmt = $this->conn->prepare($updateSql);
            $insertStmt = $this->conn->prepare($insertSql);

            foreach ($records as $row) {
                $checkParams = [
                    ':pu_id' => $pu,
                    ':party' => trim($row['party'])
                ];

                $checkStmt->execute($checkParams);

                $writeParams = [
                    ':pu_id' => $pu,
                    ':party' => trim($row['party']),
                    ':score' => (int) $row['votes'],
                    ':user'  => $user,
                    ':ip'    => $ip
                ];

                if ($checkStmt->fetch()) {
                    $updateStmt->execute($writeParams);
                } else {
                    $insertStmt->execute($writeParams);
                }
            }

           $e =  $this->conn->commit();

            return [
                'status' => true,
                'message' => 'Results saved successfully'. json_encode($records)
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw new Exception("Database error: " . $e->getMessage());
        }
    }
}
