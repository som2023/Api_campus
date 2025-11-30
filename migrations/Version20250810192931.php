<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250810192931 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP SEQUENCE utilisateurs_user_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE logs_connexion_log_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE familles_famille_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE membres_famille_membre_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE groupes_assemblee_groupe_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE membres_groupes_membre_groupe_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE sacrements_fideles_sacrement_fidele_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE dons_don_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE evenements_evenement_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE participation_evenements_participation_id_seq CASCADE');
        $this->addSql('ALTER TABLE membres_groupes DROP CONSTRAINT membres_groupes_groupe_id_fkey');
        $this->addSql('ALTER TABLE membres_groupes DROP CONSTRAINT membres_groupes_matricule_fkey');
        $this->addSql('ALTER TABLE sacrements_fideles DROP CONSTRAINT fk_sacrament_fidele');
        $this->addSql('ALTER TABLE logs_connexion DROP CONSTRAINT logs_connexion_matricule_fkey');
        $this->addSql('ALTER TABLE logs_connexion DROP CONSTRAINT logs_connexion_user_id_fkey');
        $this->addSql('ALTER TABLE dons DROP CONSTRAINT fk_don_fidele');
        $this->addSql('ALTER TABLE membres_famille DROP CONSTRAINT membres_famille_famille_id_fkey');
        $this->addSql('ALTER TABLE membres_famille DROP CONSTRAINT membres_famille_matricule_fkey');
        $this->addSql('ALTER TABLE participation_evenements DROP CONSTRAINT fk_participation_evenement');
        $this->addSql('ALTER TABLE participation_evenements DROP CONSTRAINT fk_participation_fidele');
        $this->addSql('ALTER TABLE utilisateurs DROP CONSTRAINT utilisateurs_matricule_fkey');
        $this->addSql('ALTER TABLE groupes_assemblee DROP CONSTRAINT groupes_assemblee_responsable_id_fkey');
        $this->addSql('DROP TABLE membres_groupes');
        $this->addSql('DROP TABLE evenements');
        $this->addSql('DROP TABLE familles');
        $this->addSql('DROP TABLE sacrements_fideles');
        $this->addSql('DROP TABLE logs_connexion');
        $this->addSql('DROP TABLE dons');
        $this->addSql('DROP TABLE membres_famille');
        $this->addSql('DROP TABLE participation_evenements');
        $this->addSql('DROP TABLE utilisateurs');
        $this->addSql('DROP TABLE groupes_assemblee');
        $this->addSql('ALTER TABLE fidele DROP CONSTRAINT fidele_pkey');
        $this->addSql('ALTER TABLE fidele ADD id SERIAL NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER nom SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER prenom SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER datenaissance SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER sexe SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER statutmatrimonial SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER email SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER profession SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER fonction SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER dateinscription TYPE TIMESTAMP(0) WITHOUT TIME ZONE');
        $this->addSql('ALTER TABLE fidele ALTER dateinscription SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER groupe SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER baptemeeau TYPE TIMESTAMP(0) WITHOUT TIME ZONE');
        $this->addSql('ALTER TABLE fidele ALTER baptemeeau SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER baptemesaintesprit TYPE TIMESTAMP(0) WITHOUT TIME ZONE');
        $this->addSql('ALTER TABLE fidele ALTER baptemesaintesprit SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER origine SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER premiereconfirmation SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER telephone SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER adresse SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER remarque SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER photo SET NOT NULL');
        $this->addSql('ALTER TABLE fidele ADD PRIMARY KEY (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('CREATE SEQUENCE utilisateurs_user_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE logs_connexion_log_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE familles_famille_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE membres_famille_membre_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE groupes_assemblee_groupe_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE membres_groupes_membre_groupe_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE sacrements_fideles_sacrement_fidele_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE dons_don_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE evenements_evenement_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE participation_evenements_participation_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE membres_groupes (membre_groupe_id SERIAL NOT NULL, groupe_id INT NOT NULL, matricule VARCHAR(25) NOT NULL, role VARCHAR(50) DEFAULT \'membre\' NOT NULL, date_adhesion DATE DEFAULT CURRENT_DATE NOT NULL, date_fin DATE DEFAULT NULL, fonction_specifique VARCHAR(100) DEFAULT NULL, PRIMARY KEY(membre_groupe_id))');
        $this->addSql('CREATE INDEX idx_membres_groupes_fidele ON membres_groupes (matricule)');
        $this->addSql('CREATE INDEX idx_membres_groupes_groupe ON membres_groupes (groupe_id)');
        $this->addSql('CREATE INDEX idx_membres_groupes_role ON membres_groupes (role)');
        $this->addSql('CREATE UNIQUE INDEX uniq_membre_groupe ON membres_groupes (groupe_id, matricule)');
        $this->addSql('CREATE TABLE evenements (evenement_id SERIAL NOT NULL, titre VARCHAR(100) NOT NULL, description TEXT DEFAULT NULL, date_debut TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, date_fin TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, lieu VARCHAR(100) NOT NULL, responsable VARCHAR(50) NOT NULL, PRIMARY KEY(evenement_id))');
        $this->addSql('CREATE INDEX idx_evenements_date_debut ON evenements (date_debut)');
        $this->addSql('CREATE UNIQUE INDEX unq_titre_date ON evenements (titre, date_debut)');
        $this->addSql('CREATE TABLE familles (famille_id SERIAL NOT NULL, nom_famille VARCHAR(100) NOT NULL, adresse_famille TEXT NOT NULL, telephone_famille VARCHAR(20) DEFAULT NULL, email_famille VARCHAR(100) DEFAULT NULL, date_creation TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, date_maj TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, commentaires TEXT DEFAULT NULL, PRIMARY KEY(famille_id))');
        $this->addSql('CREATE INDEX idx_familles_email ON familles (email_famille)');
        $this->addSql('CREATE INDEX idx_familles_nom ON familles (nom_famille)');
        $this->addSql('CREATE INDEX idx_familles_telephone ON familles (telephone_famille)');
        $this->addSql('CREATE UNIQUE INDEX uk_famille_contact ON familles (nom_famille, telephone_famille, email_famille)');
        $this->addSql('CREATE TABLE sacrements_fideles (sacrement_fidele_id SERIAL NOT NULL, matricule VARCHAR(25) NOT NULL, type_sacrement VARCHAR(50) NOT NULL, date_sacrement DATE NOT NULL, lieu VARCHAR(100) NOT NULL, officiant_nom VARCHAR(100) NOT NULL, PRIMARY KEY(sacrement_fidele_id))');
        $this->addSql('CREATE INDEX idx_sacrements_date ON sacrements_fideles (date_sacrement)');
        $this->addSql('CREATE INDEX idx_sacrements_fidele ON sacrements_fideles (matricule)');
        $this->addSql('CREATE TABLE logs_connexion (log_id SERIAL NOT NULL, user_id INT NOT NULL, matricule VARCHAR(25) DEFAULT NULL, action_type VARCHAR(50) NOT NULL, date_heure TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, ip_address VARCHAR(45) DEFAULT NULL, user_agent VARCHAR(255) DEFAULT NULL, details TEXT DEFAULT NULL, statut VARCHAR(20) NOT NULL, PRIMARY KEY(log_id))');
        $this->addSql('CREATE INDEX idx_logs_date ON logs_connexion (date_heure)');
        $this->addSql('CREATE INDEX idx_logs_user ON logs_connexion (user_id)');
        $this->addSql('CREATE INDEX IDX_5867E92A12B2DC9C ON logs_connexion (matricule)');
        $this->addSql('CREATE TABLE dons (don_id SERIAL NOT NULL, matricule VARCHAR(25) NOT NULL, montant NUMERIC(10, 2) NOT NULL, date_don DATE DEFAULT CURRENT_DATE NOT NULL, type_don VARCHAR(50) NOT NULL, motif_don VARCHAR(50) NOT NULL, PRIMARY KEY(don_id))');
        $this->addSql('CREATE INDEX idx_dons_date ON dons (date_don)');
        $this->addSql('CREATE INDEX idx_dons_fidele ON dons (matricule)');
        $this->addSql('CREATE INDEX idx_dons_motif ON dons (motif_don)');
        $this->addSql('CREATE TABLE membres_famille (membre_id SERIAL NOT NULL, famille_id INT NOT NULL, matricule VARCHAR(25) NOT NULL, lien_parente VARCHAR(30) NOT NULL, est_responsable BOOLEAN DEFAULT false, date_ajout TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, date_maj TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(membre_id))');
        $this->addSql('CREATE INDEX idx_membres_famille ON membres_famille (famille_id)');
        $this->addSql('CREATE INDEX idx_membres_fidele ON membres_famille (matricule)');
        $this->addSql('CREATE INDEX idx_membres_lien ON membres_famille (lien_parente)');
        $this->addSql('CREATE UNIQUE INDEX uniq_membre_famille ON membres_famille (famille_id, matricule)');
        $this->addSql('CREATE TABLE participation_evenements (participation_id SERIAL NOT NULL, evenement_id INT NOT NULL, matricule VARCHAR(25) NOT NULL, date_inscription TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP, presence BOOLEAN DEFAULT false, PRIMARY KEY(participation_id))');
        $this->addSql('CREATE UNIQUE INDEX unq_participation ON participation_evenements (evenement_id, matricule)');
        $this->addSql('CREATE INDEX IDX_3B04EBFEFD02F13 ON participation_evenements (evenement_id)');
        $this->addSql('CREATE INDEX IDX_3B04EBFE12B2DC9C ON participation_evenements (matricule)');
        $this->addSql('CREATE TABLE utilisateurs (user_id SERIAL NOT NULL, matricule VARCHAR(25) DEFAULT NULL, login VARCHAR(50) NOT NULL, password_hash VARCHAR(255) NOT NULL, email VARCHAR(100) NOT NULL, role VARCHAR(30) NOT NULL, date_creation TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL, derniere_connexion TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, statut BOOLEAN DEFAULT true NOT NULL, reset_token VARCHAR(255) DEFAULT NULL, token_expiration TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(user_id))');
        $this->addSql('CREATE INDEX idx_utilisateurs_email ON utilisateurs (email)');
        $this->addSql('CREATE INDEX idx_utilisateurs_login ON utilisateurs (login)');
        $this->addSql('CREATE INDEX idx_utilisateurs_role ON utilisateurs (role)');
        $this->addSql('CREATE UNIQUE INDEX utilisateurs_email_key ON utilisateurs (email)');
        $this->addSql('CREATE UNIQUE INDEX utilisateurs_login_key ON utilisateurs (login)');
        $this->addSql('CREATE INDEX IDX_497B315E12B2DC9C ON utilisateurs (matricule)');
        $this->addSql('CREATE TABLE groupes_assemblee (groupe_id SERIAL NOT NULL, responsable_id VARCHAR(25) NOT NULL, nom_groupe VARCHAR(100) NOT NULL, description TEXT DEFAULT NULL, date_creation DATE DEFAULT CURRENT_DATE NOT NULL, date_maj TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, statut VARCHAR(20) DEFAULT \'actif\' NOT NULL, categorie VARCHAR(50) DEFAULT NULL, reunion_habituelle VARCHAR(100) DEFAULT NULL, PRIMARY KEY(groupe_id))');
        $this->addSql('CREATE INDEX idx_groupes_nom ON groupes_assemblee (nom_groupe)');
        $this->addSql('CREATE INDEX idx_groupes_responsable ON groupes_assemblee (responsable_id)');
        $this->addSql('CREATE INDEX idx_groupes_statut ON groupes_assemblee (statut)');
        $this->addSql('CREATE UNIQUE INDEX uniq_nom_groupe ON groupes_assemblee (nom_groupe)');
        $this->addSql('ALTER TABLE membres_groupes ADD CONSTRAINT membres_groupes_groupe_id_fkey FOREIGN KEY (groupe_id) REFERENCES groupes_assemblee (groupe_id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE membres_groupes ADD CONSTRAINT membres_groupes_matricule_fkey FOREIGN KEY (matricule) REFERENCES fidele (matricule) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE sacrements_fideles ADD CONSTRAINT fk_sacrament_fidele FOREIGN KEY (matricule) REFERENCES fidele (matricule) ON UPDATE CASCADE ON DELETE RESTRICT NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE logs_connexion ADD CONSTRAINT logs_connexion_matricule_fkey FOREIGN KEY (matricule) REFERENCES fidele (matricule) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE logs_connexion ADD CONSTRAINT logs_connexion_user_id_fkey FOREIGN KEY (user_id) REFERENCES utilisateurs (user_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE dons ADD CONSTRAINT fk_don_fidele FOREIGN KEY (matricule) REFERENCES fidele (matricule) ON UPDATE CASCADE ON DELETE RESTRICT NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE membres_famille ADD CONSTRAINT membres_famille_famille_id_fkey FOREIGN KEY (famille_id) REFERENCES familles (famille_id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE membres_famille ADD CONSTRAINT membres_famille_matricule_fkey FOREIGN KEY (matricule) REFERENCES fidele (matricule) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE participation_evenements ADD CONSTRAINT fk_participation_evenement FOREIGN KEY (evenement_id) REFERENCES evenements (evenement_id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE participation_evenements ADD CONSTRAINT fk_participation_fidele FOREIGN KEY (matricule) REFERENCES fidele (matricule) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE utilisateurs ADD CONSTRAINT utilisateurs_matricule_fkey FOREIGN KEY (matricule) REFERENCES fidele (matricule) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE groupes_assemblee ADD CONSTRAINT groupes_assemblee_responsable_id_fkey FOREIGN KEY (responsable_id) REFERENCES fidele (matricule) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('DROP INDEX pk_fidele');
        $this->addSql('ALTER TABLE fidele DROP id');
        $this->addSql('ALTER TABLE fidele ALTER nom DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER prenom DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER datenaissance DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER sexe DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER statutmatrimonial DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER email DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER profession DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER fonction DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER dateinscription TYPE DATE');
        $this->addSql('ALTER TABLE fidele ALTER dateinscription DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER groupe DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER baptemeeau TYPE DATE');
        $this->addSql('ALTER TABLE fidele ALTER baptemeeau DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER baptemesaintesprit TYPE DATE');
        $this->addSql('ALTER TABLE fidele ALTER baptemesaintesprit DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER origine DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER premiereconfirmation DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER telephone DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER adresse DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER remarque DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ALTER photo DROP NOT NULL');
        $this->addSql('ALTER TABLE fidele ADD PRIMARY KEY (matricule)');
    }
}
