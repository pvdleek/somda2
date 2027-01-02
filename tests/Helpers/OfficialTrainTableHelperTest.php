<?php

declare(strict_types=1);

namespace App\Tests\Helpers;

use App\Entity\Characteristic;
use App\Entity\Location;
use App\Entity\OfficialFootnote;
use App\Entity\OfficialTrainTable;
use App\Entity\Route;
use App\Entity\Transporter;
use App\Helpers\OfficialTrainTableHelper;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectRepository;
use PHPUnit\Framework\TestCase;

class OfficialTrainTableHelperTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = \sys_get_temp_dir().'/'.\uniqid('somda_iff_', true);
        \mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        \unlink($this->directory.'/timetbls.dat');
        \rmdir($this->directory);
    }

    public function testProcessTrainTablesLinksFootnote(): void
    {
        \file_put_contents($this->directory.'/timetbls.dat', \implode("\n", [
            '#00000001',
            '%100,01234,      ,001,002',
            '-00042,000,999',
            '&IC  ,001,002',
            '>ut     ,1000',
            '<asd    ,1030',
        ])."\n");

        $footnote = new OfficialFootnote();
        $footnote_repository = $this->createMock(ObjectRepository::class);
        $footnote_repository
            ->expects($this->once())
            ->method('findOneBy')
            ->with(['footnote_id' => 42])
            ->willReturn($footnote);

        $repositories = [OfficialFootnote::class => $footnote_repository];
        foreach ([Transporter::class, Route::class, Characteristic::class, Location::class] as $class) {
            $repositories[$class] = $this->createMock(ObjectRepository::class);
            $repositories[$class]->method('findOneBy')->willReturn(new $class());
        }

        $persisted = [];
        $entity_manager = $this->createMock(EntityManagerInterface::class);
        $entity_manager->method('persist')->willReturnCallback(function (object $entity) use (&$persisted): void {
            $persisted[] = $entity;
        });
        $doctrine = $this->createMock(ManagerRegistry::class);
        $doctrine->method('getManager')->willReturn($entity_manager);
        $doctrine->method('getRepository')->willReturnCallback(fn (string $class) => $repositories[$class]);

        $helper = new OfficialTrainTableHelper($doctrine);
        $helper->setDirectory($this->directory);
        $helper->processTrainTables();

        $this->assertCount(2, $persisted);
        foreach ($persisted as $train_table) {
            $this->assertInstanceOf(OfficialTrainTable::class, $train_table);
            $this->assertSame($footnote, $train_table->footnote);
        }
    }
}
