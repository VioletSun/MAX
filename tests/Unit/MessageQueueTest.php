<?php

declare(strict_types=1);

namespace VioletSun\MAX\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use VioletSun\MAX\Builder\MessageBuilder;
use VioletSun\MAX\Models\Max\MaxMessageQueue;
use VioletSun\MAX\Tests\TestCase;

class MessageQueueTest extends TestCase
{
    use RefreshDatabase;

    protected function defineDatabaseMigrations($app): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }

    public function test_queue_uses_default_priority(): void
    {
        $message = (new MessageBuilder())
            ->chatId(123)
            ->text('Message')
            ->queue();

        $this->assertSame(99, $message->priority);
        $this->assertArrayNotHasKey('priority', $message->data);
    }

    public function test_queue_stores_custom_priority(): void
    {
        $message = (new MessageBuilder())
            ->chatId(123)
            ->priority(1)
            ->text('Urgent message')
            ->queue();

        $this->assertSame(1, $message->priority);
        $this->assertSame(1, MaxMessageQueue::query()->value('priority'));
    }
}
