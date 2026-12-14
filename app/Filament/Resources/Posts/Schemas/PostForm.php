<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Content')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(200)
                                    ->live(onBlur: true)
                                    // Fill the slug from the title until the slug is edited by hand
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                                        if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(200)
                                    ->alphaDash()
                                    ->unique(Post::class, 'slug', ignoreRecord: true)
                                    ->prefix('/blog/'),
                                Textarea::make('excerpt')
                                    ->rows(3)
                                    ->maxLength(320)
                                    ->helperText('Short summary for the blog list and the home page.'),
                                RichEditor::make('body')
                                    ->columnSpanFull(),
                            ]),

                        Section::make('SEO')
                            ->description('Optional. When empty, the title and excerpt are used.')
                            ->collapsible()
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Meta title')
                                    ->maxLength(70),
                                Textarea::make('meta_description')
                                    ->label('Meta description')
                                    ->rows(2)
                                    ->maxLength(320),
                                TextInput::make('canonical_url')
                                    ->label('Canonical URL')
                                    ->url()
                                    ->maxLength(2048)
                                    ->helperText('Only when this post was published first on another site. Empty = this page.'),
                                Toggle::make('noindex')
                                    ->label('Hide from search engines (noindex)')
                                    ->helperText('Also removes the post from the sitemap.'),
                            ]),
                    ]),

                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Publishing')
                            ->schema([
                                Toggle::make('is_published')
                                    ->label('Published')
                                    ->default(false),
                                DateTimePicker::make('published_at')
                                    ->label('Publish date')
                                    ->default(now())
                                    ->helperText('Future dates stay hidden until then.'),
                            ]),

                        Section::make('Cover image')
                            ->schema([
                                CuratorPicker::make('cover_id')
                                    ->hiddenLabel()
                                    ->relationship('cover', 'id')
                                    ->acceptedFileTypes(['image/*'])
                                    ->maxSize(4096),
                            ]),
                    ]),
            ]);
    }
}
