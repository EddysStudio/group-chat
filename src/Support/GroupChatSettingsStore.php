<?php

namespace EddysStudio\GroupChat\Support;

use Illuminate\Support\Facades\Storage;

class GroupChatSettingsStore
{
    public const FILE = 'group-chat/settings.json';

    public const DISK = 'local';

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'anonimus' => true,
            'url' => 'ourchat',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        $disk = Storage::disk(self::DISK);

        $saved = $disk->exists(self::FILE)
            ? json_decode($disk->get(self::FILE), true) ?? []
            : [];

        return [...self::defaults(), ...$saved];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = self::all();

        return $settings[$key] ?? $default;
    }

    /**
     * @param array<string, mixed> $values
     */
    public static function save(array $values): void
    {
        $merged = [...self::all(), ...$values];

        Storage::disk(self::DISK)->put(
            self::FILE,
            json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        );
    }
}
