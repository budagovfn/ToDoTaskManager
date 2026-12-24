<?php
// Business entities. Properties are private, read through getters.

// Common part of all lookup tables: an id and a label
abstract class Lookup
{
    private int $id;
    private string $label;

    public function __construct(int $id, string $label)
    {
        $this->id = $id;
        $this->label = $label;
    }

    public function getId(): int { return $this->id; }
    public function getLabel(): string { return $this->label; }
}

class Category extends Lookup {}
class Type extends Lookup {}
class Tag extends Lookup {}

class Status extends Lookup
{
    // ids from sql/seed.sql
    const NOT_COMPLETED = 1;
    const COMPLETED = 2;
    const FREEZED = 3;
    const IN_PROGRESS = 4;
}

class Priority extends Lookup
{
    private bool $isUrgent;
    private int $importance; // 0 = not, 1 = somewhat, 2 = important

    public function __construct(int $id, string $label, bool $isUrgent, int $importance)
    {
        parent::__construct($id, $label);
        $this->isUrgent = $isUrgent;
        $this->importance = $importance;
    }

    public function isUrgent(): bool { return $this->isUrgent; }
    public function getImportance(): int { return $this->importance; }
}

class Task
{
    private int $id;
    private string $name;
    private Priority $priority;
    private Status $status;
    private Type $type;
    private ?Category $category;
    private ?string $deadline;    // Y-m-d
    private ?string $place;
    private ?string $description;
    private array $tags;          // Tag objects
    private string $createdAt;    // Y-m-d
    private ?string $completedAt; // Y-m-d
    private bool $archived;

    public function __construct(int $id, string $name, Priority $priority, Status $status, Type $type,
        ?Category $category = null, ?string $deadline = null, ?string $place = null,
        ?string $description = null, array $tags = [], string $createdAt = '',
        ?string $completedAt = null, bool $archived = false)
    {
        $this->id = $id;
        $this->name = $name;
        $this->priority = $priority;
        $this->status = $status;
        $this->type = $type;
        $this->category = $category;
        $this->deadline = $deadline;
        $this->place = $place;
        $this->description = $description;
        $this->tags = $tags;
        $this->createdAt = $createdAt;
        $this->completedAt = $completedAt;
        $this->archived = $archived;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPriority(): Priority { return $this->priority; }
    public function getStatus(): Status { return $this->status; }
    public function getType(): Type { return $this->type; }
    public function getCategory(): ?Category { return $this->category; }
    public function getDeadline(): ?string { return $this->deadline; }
    public function getPlace(): ?string { return $this->place; }
    public function getDescription(): ?string { return $this->description; }
    public function getTags(): array { return $this->tags; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getCompletedAt(): ?string { return $this->completedAt; }
    public function isArchived(): bool { return $this->archived; }

    public function hasTag(int $idTag): bool
    {
        foreach ($this->tags as $tag) {
            if ($tag->getId() === $idTag) return true;
        }
        return false;
    }

    public function isCompleted(): bool
    {
        return $this->status->getId() === Status::COMPLETED;
    }

    // Still to be done: neither completed nor freezed
    public function isOpen(): bool
    {
        return in_array($this->status->getId(), [Status::NOT_COMPLETED, Status::IN_PROGRESS], true);
    }

    // Only open tasks can be late
    public function isOverdue(): bool
    {
        return $this->isOpen()
            && $this->deadline !== null && $this->deadline < date('Y-m-d');
    }

    public function isUpcoming(int $days = 7): bool
    {
        return $this->isOpen()
            && $this->deadline !== null && $this->deadline >= date('Y-m-d')
            && $this->deadline <= date('Y-m-d', strtotime("+$days days"));
    }
}
