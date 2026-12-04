<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251204000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add option to make the contest problemset public.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contest ADD problemset_public TINYINT(1) DEFAULT 0 NOT NULL COMMENT \'Is the problemset (statements, attachments, samples) visible to anonymous visitors once the contest has started?\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contest DROP problemset_public');
    }

    public function isTransactional(): bool
    {
        return false;
    }
}
