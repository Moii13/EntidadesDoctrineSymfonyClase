<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201195110 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE employee (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(50) NOT NULL, last_name VARCHAR(50) NOT NULL, birth_date DATE DEFAULT NULL, is_active TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE label (id INT AUTO_INCREMENT NOT NULL, description VARCHAR(50) NOT NULL, short_name VARCHAR(50) NOT NULL, is_archived TINYINT NOT NULL, UNIQUE INDEX UNIQ_EA750E83EE4B093 (short_name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE task (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(100) NOT NULL, priority INT NOT NULL, code VARCHAR(100) NOT NULL, estimated_time INT DEFAULT NULL, details TINYTEXT NOT NULL, creator_id INT NOT NULL, UNIQUE INDEX UNIQ_527EDB252B36786B (title), INDEX IDX_527EDB2561220EA6 (creator_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE task ADD CONSTRAINT FK_527EDB2561220EA6 FOREIGN KEY (creator_id) REFERENCES employee (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE task DROP FOREIGN KEY FK_527EDB2561220EA6');
        $this->addSql('DROP TABLE employee');
        $this->addSql('DROP TABLE label');
        $this->addSql('DROP TABLE task');
    }
}
