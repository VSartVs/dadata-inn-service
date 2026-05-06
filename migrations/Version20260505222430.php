<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260505222430 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE organization
                                        (
                                            id INT AUTO_INCREMENT NOT NULL,
                                            name VARCHAR(255) NOT NULL,
                                            inn VARCHAR(12) NOT NULL,
                                            status VARCHAR(25) NOT NULL,
                                            okved VARCHAR(8) NOT NULL,
                                            created_at DATETIME NOT NULL,
                                            updated_at DATETIME NOT NULL,
                                            UNIQUE INDEX UNIQ_C1EE637CE93323CB (inn),
                                            PRIMARY KEY (id)
                                        )
                            DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
   }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE organization');
    }
}
