<?php

namespace App\Providers;

use Native\Desktop\Facades\Window;
use Native\Laravel\Facades\MenuBar;
use Native\Laravel\Facades\Menu;
use Native\Laravel\Facades\MenuItem;
use Native\Laravel\Facades\Notification;
use Native\Desktop\Contracts\ProvidesPhpIni;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Executed once the native application has been booted.
     * Use this method to open windows, register global shortcuts, etc.
     */
    public function boot(): void
    {
        // Main window
        Window::open()
            ->width(1200)
            ->height(800)
            ->minWidth(900)
            ->minHeight(600)
            ->title('DevPulse — GitHub Dashboard')
            ->titleBarHidden(false);
 
        // System tray menu
        MenuBar::create()
            ->icon(public_path('tray-icon.png')) // add a 16x16 png icon to public/
            ->label('DevPulse')
            ->withContextMenu(
                Menu::new()
                    ->label('DevPulse')
                    ->separator()
                    ->link('/', 'Open Dashboard')
                    ->separator()
                    ->link('/cache/clear', 'Refresh Data')  // Note: use POST in production
                    ->separator()
                    ->quit()
            );
 
        // Boot notification
        Notification::new()
            ->title('DevPulse Ready')
            ->message('Your GitHub dashboard is live!')
            ->show();
    }

    /**
     * Return an array of php.ini directives to be set.
     */
    public function phpIni(): array
    {
        return [
        ];
    }
}
