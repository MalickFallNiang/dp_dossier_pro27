<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211093058 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE auteur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_497DD634A4D60759 (libelle), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE compte (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, mot_de_passe_hache VARCHAR(255) NOT NULL, etat VARCHAR(255) NOT NULL, declaration_empechement TINYINT NOT NULL, consentement_rgpd TINYINT NOT NULL, date_creation DATETIME NOT NULL, role_id INT NOT NULL, parametres_accessibilite_id INT NOT NULL, UNIQUE INDEX UNIQ_CFF65260E7927C74 (email), UNIQUE INDEX UNIQ_CFF652604535D647 (parametres_accessibilite_id), INDEX IDX_CFF65260D60322AC (role_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE enregistrement_audio (id INT AUTO_INCREMENT NOT NULL, chapitre VARCHAR(255) NOT NULL, fichier VARCHAR(255) NOT NULL, duree INT DEFAULT NULL, etat VARCHAR(255) NOT NULL, motif_refus LONGTEXT DEFAULT NULL, date_depot DATETIME NOT NULL, compte_id INT NOT NULL, livre_id INT NOT NULL, version_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_863487BF4BBC2705 (version_id), INDEX IDX_863487BFF2C56620 (compte_id), INDEX IDX_863487BF37D925CB (livre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE favori (id INT AUTO_INCREMENT NOT NULL, date_ajout DATETIME NOT NULL, compte_id INT NOT NULL, livre_id INT NOT NULL, UNIQUE INDEX UNIQ_EF85A2CCF2C5662037D925CB (compte_id, livre_id), INDEX IDX_EF85A2CCF2C56620 (compte_id), INDEX IDX_EF85A2CC37D925CB (livre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE journal (id INT AUTO_INCREMENT NOT NULL, date DATETIME NOT NULL, action VARCHAR(100) NOT NULL, objet VARCHAR(255) NOT NULL, valeur_avant LONGTEXT DEFAULT NULL, valeur_apres LONGTEXT DEFAULT NULL, niveau VARCHAR(20) NOT NULL, compte_id INT DEFAULT NULL, INDEX IDX_C1A7E74DF2C56620 (compte_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lecture (id INT AUTO_INCREMENT NOT NULL, derniere_position INT NOT NULL, progression DOUBLE PRECISION NOT NULL, date_debut DATETIME NOT NULL, date_derniere_lecture DATETIME NOT NULL, compte_id INT NOT NULL, version_id INT NOT NULL, UNIQUE INDEX UNIQ_C1677948F2C566204BBC2705 (compte_id, version_id), INDEX IDX_C1677948F2C56620 (compte_id), INDEX IDX_C16779484BBC2705 (version_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE livre (id INT AUTO_INCREMENT NOT NULL, isbn VARCHAR(17) NOT NULL, titre VARCHAR(255) NOT NULL, langue VARCHAR(10) NOT NULL, resume LONGTEXT DEFAULT NULL, couverture VARCHAR(255) DEFAULT NULL, couverture_alt VARCHAR(255) DEFAULT NULL, statut VARCHAR(255) NOT NULL, categorie_id INT NOT NULL, UNIQUE INDEX UNIQ_AC634F99CC1CF4E6 (isbn), INDEX IDX_AC634F99BCF5E72D (categorie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE livre_auteur (livre_id INT NOT NULL, auteur_id INT NOT NULL, INDEX IDX_A11876B537D925CB (livre_id), INDEX IDX_A11876B560BB6FE6 (auteur_id), PRIMARY KEY (livre_id, auteur_id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE parametres_accessibilite (id INT AUTO_INCREMENT NOT NULL, mode_simplifie TINYINT NOT NULL, contraste VARCHAR(20) NOT NULL, taille_texte INT NOT NULL, format_prefere VARCHAR(255) DEFAULT NULL, voix VARCHAR(100) DEFAULT NULL, vitesse_audio DOUBLE PRECISION NOT NULL, transcription_auto TINYINT NOT NULL, table_braille VARCHAR(50) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE role (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(50) NOT NULL, permissions JSON NOT NULL, UNIQUE INDEX UNIQ_57698A6AA4D60759 (libelle), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE version_accessible (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, origine VARCHAR(255) NOT NULL, fichier_chiffre VARCHAR(255) NOT NULL, duree INT DEFAULT NULL, narrateur VARCHAR(150) DEFAULT NULL, date_ajout DATETIME NOT NULL, date_archivage DATETIME DEFAULT NULL, livre_id INT NOT NULL, INDEX IDX_5F8676A537D925CB (livre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('ALTER TABLE compte ADD CONSTRAINT FK_CFF65260D60322AC FOREIGN KEY (role_id) REFERENCES role (id)');
        $this->addSql('ALTER TABLE compte ADD CONSTRAINT FK_CFF652604535D647 FOREIGN KEY (parametres_accessibilite_id) REFERENCES parametres_accessibilite (id)');
        $this->addSql('ALTER TABLE enregistrement_audio ADD CONSTRAINT FK_863487BFF2C56620 FOREIGN KEY (compte_id) REFERENCES compte (id)');
        $this->addSql('ALTER TABLE enregistrement_audio ADD CONSTRAINT FK_863487BF37D925CB FOREIGN KEY (livre_id) REFERENCES livre (id)');
        $this->addSql('ALTER TABLE enregistrement_audio ADD CONSTRAINT FK_863487BF4BBC2705 FOREIGN KEY (version_id) REFERENCES version_accessible (id)');
        $this->addSql('ALTER TABLE favori ADD CONSTRAINT FK_EF85A2CCF2C56620 FOREIGN KEY (compte_id) REFERENCES compte (id)');
        $this->addSql('ALTER TABLE favori ADD CONSTRAINT FK_EF85A2CC37D925CB FOREIGN KEY (livre_id) REFERENCES livre (id)');
        $this->addSql('ALTER TABLE journal ADD CONSTRAINT FK_C1A7E74DF2C56620 FOREIGN KEY (compte_id) REFERENCES compte (id)');
        $this->addSql('ALTER TABLE lecture ADD CONSTRAINT FK_C1677948F2C56620 FOREIGN KEY (compte_id) REFERENCES compte (id)');
        $this->addSql('ALTER TABLE lecture ADD CONSTRAINT FK_C16779484BBC2705 FOREIGN KEY (version_id) REFERENCES version_accessible (id)');
        $this->addSql('ALTER TABLE livre ADD CONSTRAINT FK_AC634F99BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id)');
        $this->addSql('ALTER TABLE livre_auteur ADD CONSTRAINT FK_A11876B537D925CB FOREIGN KEY (livre_id) REFERENCES livre (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE livre_auteur ADD CONSTRAINT FK_A11876B560BB6FE6 FOREIGN KEY (auteur_id) REFERENCES auteur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE version_accessible ADD CONSTRAINT FK_5F8676A537D925CB FOREIGN KEY (livre_id) REFERENCES livre (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE compte DROP FOREIGN KEY FK_CFF65260D60322AC');
        $this->addSql('ALTER TABLE compte DROP FOREIGN KEY FK_CFF652604535D647');
        $this->addSql('ALTER TABLE enregistrement_audio DROP FOREIGN KEY FK_863487BFF2C56620');
        $this->addSql('ALTER TABLE enregistrement_audio DROP FOREIGN KEY FK_863487BF37D925CB');
        $this->addSql('ALTER TABLE enregistrement_audio DROP FOREIGN KEY FK_863487BF4BBC2705');
        $this->addSql('ALTER TABLE favori DROP FOREIGN KEY FK_EF85A2CCF2C56620');
        $this->addSql('ALTER TABLE favori DROP FOREIGN KEY FK_EF85A2CC37D925CB');
        $this->addSql('ALTER TABLE journal DROP FOREIGN KEY FK_C1A7E74DF2C56620');
        $this->addSql('ALTER TABLE lecture DROP FOREIGN KEY FK_C1677948F2C56620');
        $this->addSql('ALTER TABLE lecture DROP FOREIGN KEY FK_C16779484BBC2705');
        $this->addSql('ALTER TABLE livre DROP FOREIGN KEY FK_AC634F99BCF5E72D');
        $this->addSql('ALTER TABLE livre_auteur DROP FOREIGN KEY FK_A11876B537D925CB');
        $this->addSql('ALTER TABLE livre_auteur DROP FOREIGN KEY FK_A11876B560BB6FE6');
        $this->addSql('ALTER TABLE version_accessible DROP FOREIGN KEY FK_5F8676A537D925CB');
        $this->addSql('DROP TABLE auteur');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE compte');
        $this->addSql('DROP TABLE enregistrement_audio');
        $this->addSql('DROP TABLE favori');
        $this->addSql('DROP TABLE journal');
        $this->addSql('DROP TABLE lecture');
        $this->addSql('DROP TABLE livre');
        $this->addSql('DROP TABLE livre_auteur');
        $this->addSql('DROP TABLE parametres_accessibilite');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE version_accessible');
    }
}
