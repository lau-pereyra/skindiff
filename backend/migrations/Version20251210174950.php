<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251210174950 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE loot_box (id SERIAL NOT NULL, creator_id INT NOT NULL, name VARCHAR(255) NOT NULL, price DOUBLE PRECISION NOT NULL, is_free BOOLEAN NOT NULL, image VARCHAR(512) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_EEE23CD61220EA6 ON loot_box (creator_id)');
        $this->addSql('CREATE TABLE loot_box_skin_variant (loot_box_id INT NOT NULL, skin_variant_id INT NOT NULL, PRIMARY KEY(loot_box_id, skin_variant_id))');
        $this->addSql('CREATE INDEX IDX_63B775362D7833 ON loot_box_skin_variant (loot_box_id)');
        $this->addSql('CREATE INDEX IDX_63B775378B7806D ON loot_box_skin_variant (skin_variant_id)');
        $this->addSql('CREATE TABLE refresh_tokens (id SERIAL NOT NULL, refresh_token VARCHAR(128) NOT NULL, username VARCHAR(255) NOT NULL, valid TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9BACE7E1C74F2195 ON refresh_tokens (refresh_token)');
        $this->addSql('CREATE TABLE skin (id SERIAL NOT NULL, name VARCHAR(255) NOT NULL, weapon VARCHAR(255) NOT NULL, image VARCHAR(512) NOT NULL, rarity VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE skin_variant (id SERIAL NOT NULL, skin_id INT NOT NULL, owner_id INT DEFAULT NULL, quality VARCHAR(255) NOT NULL, price NUMERIC(5, 2) NOT NULL, stock INT NOT NULL, drop_rate DOUBLE PRECISION NOT NULL, is_owned BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_28E7022F404637F ON skin_variant (skin_id)');
        $this->addSql('CREATE INDEX IDX_28E70227E3C61F9 ON skin_variant (owner_id)');
        $this->addSql('CREATE TABLE transaction (id SERIAL NOT NULL, owner_id INT NOT NULL, loot_box_id INT DEFAULT NULL, skin_variant_id INT DEFAULT NULL, amount NUMERIC(5, 2) NOT NULL, type VARCHAR(50) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_723705D17E3C61F9 ON transaction (owner_id)');
        $this->addSql('CREATE INDEX IDX_723705D162D7833 ON transaction (loot_box_id)');
        $this->addSql('CREATE INDEX IDX_723705D178B7806D ON transaction (skin_variant_id)');
        $this->addSql('COMMENT ON COLUMN transaction.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE "user" (id SERIAL NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, username VARCHAR(50) NOT NULL, balance DOUBLE PRECISION NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
        $this->addSql('CREATE TABLE user_history (id SERIAL NOT NULL, owner_id INT NOT NULL, skin_variant_id INT NOT NULL, loot_box_id INT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_7FB76E417E3C61F9 ON user_history (owner_id)');
        $this->addSql('CREATE INDEX IDX_7FB76E4178B7806D ON user_history (skin_variant_id)');
        $this->addSql('CREATE INDEX IDX_7FB76E4162D7833 ON user_history (loot_box_id)');
        $this->addSql('COMMENT ON COLUMN user_history.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE loot_box ADD CONSTRAINT FK_EEE23CD61220EA6 FOREIGN KEY (creator_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE loot_box_skin_variant ADD CONSTRAINT FK_63B775362D7833 FOREIGN KEY (loot_box_id) REFERENCES loot_box (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE loot_box_skin_variant ADD CONSTRAINT FK_63B775378B7806D FOREIGN KEY (skin_variant_id) REFERENCES skin_variant (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE skin_variant ADD CONSTRAINT FK_28E7022F404637F FOREIGN KEY (skin_id) REFERENCES skin (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE skin_variant ADD CONSTRAINT FK_28E70227E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D17E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D162D7833 FOREIGN KEY (loot_box_id) REFERENCES loot_box (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D178B7806D FOREIGN KEY (skin_variant_id) REFERENCES skin_variant (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_history ADD CONSTRAINT FK_7FB76E417E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_history ADD CONSTRAINT FK_7FB76E4178B7806D FOREIGN KEY (skin_variant_id) REFERENCES skin_variant (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_history ADD CONSTRAINT FK_7FB76E4162D7833 FOREIGN KEY (loot_box_id) REFERENCES loot_box (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE loot_box DROP CONSTRAINT FK_EEE23CD61220EA6');
        $this->addSql('ALTER TABLE loot_box_skin_variant DROP CONSTRAINT FK_63B775362D7833');
        $this->addSql('ALTER TABLE loot_box_skin_variant DROP CONSTRAINT FK_63B775378B7806D');
        $this->addSql('ALTER TABLE skin_variant DROP CONSTRAINT FK_28E7022F404637F');
        $this->addSql('ALTER TABLE skin_variant DROP CONSTRAINT FK_28E70227E3C61F9');
        $this->addSql('ALTER TABLE transaction DROP CONSTRAINT FK_723705D17E3C61F9');
        $this->addSql('ALTER TABLE transaction DROP CONSTRAINT FK_723705D162D7833');
        $this->addSql('ALTER TABLE transaction DROP CONSTRAINT FK_723705D178B7806D');
        $this->addSql('ALTER TABLE user_history DROP CONSTRAINT FK_7FB76E417E3C61F9');
        $this->addSql('ALTER TABLE user_history DROP CONSTRAINT FK_7FB76E4178B7806D');
        $this->addSql('ALTER TABLE user_history DROP CONSTRAINT FK_7FB76E4162D7833');
        $this->addSql('DROP TABLE loot_box');
        $this->addSql('DROP TABLE loot_box_skin_variant');
        $this->addSql('DROP TABLE refresh_tokens');
        $this->addSql('DROP TABLE skin');
        $this->addSql('DROP TABLE skin_variant');
        $this->addSql('DROP TABLE transaction');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE user_history');
    }
}
