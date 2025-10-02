<?php
class Order {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function create($data, $cartItems) {
        try {
            $this->db->beginTransaction();

            $query = "INSERT INTO commandes (nom_client, email_client, adresse_client, telephone_client, total, details_paiement) 
                      VALUES (:nom_client, :email_client, :adresse_client, :telephone_client, :total, :details_paiement)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':nom_client' => $data['nom_client'],
                ':email_client' => $data['email_client'],
                ':adresse_client' => $data['adresse_client'],
                ':telephone_client' => $data['telephone_client'] ?? null,
                ':total' => $data['total'],
                ':details_paiement' => json_encode(['type_carte' => $data['type_carte'], 'numero_carte' => substr($data['numero_carte'], -4)])
            ]);
            $order_id = $this->db->lastInsertId();

            $query = "INSERT INTO commande_details (commande_id, produit_id, quantite, prix_unitaire) 
                      VALUES (:commande_id, :produit_id, :quantite, :prix_unitaire)";
            $stmt = $this->db->prepare($query);

            foreach ($cartItems as $item) {
                $stmt->execute([
                    ':commande_id' => $order_id,
                    ':produit_id' => $item['id'],
                    ':quantite' => $item['quantity'],
                    ':prix_unitaire' => $item['prix']
                ]);

                $updateStock = "UPDATE produits SET stock = stock - :quantite WHERE id = :produit_id";
                $stockStmt = $this->db->prepare($updateStock);
                $stockStmt->execute([':quantite' => $item['quantity'], ':produit_id' => $item['id']]);
            }

            $this->db->commit();
            return $order_id;
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw new Exception("Erreur lors de la création de la commande : " . $e->getMessage());
        }
    }

    public function getById($id) {
        $query = "SELECT c.*, cd.produit_id, cd.quantite, cd.prix_unitaire, p.nom AS produit_nom, p.image 
                  FROM commandes c 
                  LEFT JOIN commande_details cd ON c.id = cd.commande_id 
                  LEFT JOIN produits p ON cd.produit_id = p.id 
                  WHERE c.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$results) {
            return false;
        }

        $order = [
            'id' => $results[0]['id'],
            'nom_client' => $results[0]['nom_client'],
            'email_client' => $results[0]['email_client'],
            'adresse_client' => $results[0]['adresse_client'],
            'telephone_client' => $results[0]['telephone_client'],
            'total' => $results[0]['total'],
            'statut' => $results[0]['statut'],
            'created_at' => $results[0]['created_at'],
            'details' => []
        ];

        foreach ($results as $row) {
            if ($row['produit_id']) {
                $order['details'][] = [
                    'produit_id' => $row['produit_id'],
                    'produit_nom' => $row['produit_nom'],
                    'image' => $row['image'],
                    'quantite' => $row['quantite'],
                    'prix_unitaire' => $row['prix_unitaire']
                ];
            }
        }
        return $order;
    }
}
?>