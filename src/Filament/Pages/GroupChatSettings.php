<?php

namespace EddysStudio\GroupChat\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use UnitEnum;
use EddysStudio\GroupChat\Support\GroupChatSettingsStore;

class GroupChatSettings extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string | UnitEnum | null $navigationGroup = 'Our chat';

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $title = 'Chat settings';

    protected string $view = 'group-chat::filament.pages.settings';

    /** @var array<string, mixed> | null */
    public ?array $data = [];

    public ?array $store = [];

    private const SETTINGS_FILE = 'group-chat/settings.json';

    public function mount(): void
    {
        $this->store = GroupChatSettingsStore::all();
        $this->form->fill($this->store);
    }

    public function form(Schema $schema): Schema
    {
        $params = array_keys($this->store);
        return $schema
            ->components([
                Toggle::make($params[0])
                    ->label('Available to anonymous users'),
                TextInput::make($params[1])
                    ->label('Path to chat')
                    ->string()
                    ->required(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {

        GroupChatSettingsStore::save($this->form->getState());

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
