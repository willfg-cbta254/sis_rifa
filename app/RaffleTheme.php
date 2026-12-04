<?php

namespace App;

enum RaffleTheme: string
{
    case Red = 'red';
    case Blue = 'blue';
    case Emerald = 'emerald';
    case Violet = 'violet';
    case Amber = 'amber';
    case Pink = 'pink';

    public function label(): string
    {
        return match ($this) {
            self::Red => 'Rojo',
            self::Blue => 'Azul',
            self::Emerald => 'Verde',
            self::Violet => 'Morado',
            self::Amber => 'Ámbar',
            self::Pink => 'Rosa',
        };
    }

    public function swatch(): string
    {
        return match ($this) {
            self::Red => 'from-red-600 to-rose-600',
            self::Blue => 'from-blue-600 to-indigo-600',
            self::Emerald => 'from-emerald-600 to-teal-600',
            self::Violet => 'from-violet-600 to-purple-600',
            self::Amber => 'from-amber-500 to-orange-600',
            self::Pink => 'from-pink-600 to-rose-600',
        };
    }

    public function heroGradient(): string
    {
        return match ($this) {
            self::Red => 'from-red-700 via-red-600 to-rose-600',
            self::Blue => 'from-blue-700 via-blue-600 to-indigo-600',
            self::Emerald => 'from-emerald-700 via-emerald-600 to-teal-600',
            self::Violet => 'from-violet-700 via-violet-600 to-purple-600',
            self::Amber => 'from-amber-600 via-amber-500 to-orange-600',
            self::Pink => 'from-pink-700 via-pink-600 to-rose-600',
        };
    }

    public function heroShadow(): string
    {
        return match ($this) {
            self::Red => 'shadow-red-900/10',
            self::Blue => 'shadow-blue-900/10',
            self::Emerald => 'shadow-emerald-900/10',
            self::Violet => 'shadow-violet-900/10',
            self::Amber => 'shadow-amber-900/10',
            self::Pink => 'shadow-pink-900/10',
        };
    }

    public function progress(): string
    {
        return match ($this) {
            self::Red => 'to-rose-100',
            self::Blue => 'to-blue-100',
            self::Emerald => 'to-emerald-100',
            self::Violet => 'to-violet-100',
            self::Amber => 'to-amber-100',
            self::Pink => 'to-pink-100',
        };
    }

    public function heroButton(): string
    {
        return match ($this) {
            self::Red => 'text-red-700 shadow-red-950/20 hover:bg-rose-50',
            self::Blue => 'text-blue-700 shadow-blue-950/20 hover:bg-blue-50',
            self::Emerald => 'text-emerald-700 shadow-emerald-950/20 hover:bg-emerald-50',
            self::Violet => 'text-violet-700 shadow-violet-950/20 hover:bg-violet-50',
            self::Amber => 'text-amber-700 shadow-amber-950/20 hover:bg-amber-50',
            self::Pink => 'text-pink-700 shadow-pink-950/20 hover:bg-pink-50',
        };
    }

    public function heroCardShadow(): string
    {
        return match ($this) {
            self::Red => 'shadow-red-950/20',
            self::Blue => 'shadow-blue-950/20',
            self::Emerald => 'shadow-emerald-950/20',
            self::Violet => 'shadow-violet-950/20',
            self::Amber => 'shadow-amber-950/20',
            self::Pink => 'shadow-pink-950/20',
        };
    }

    public function heroCardShadowStrong(): string
    {
        return match ($this) {
            self::Red => 'shadow-red-950/30',
            self::Blue => 'shadow-blue-950/30',
            self::Emerald => 'shadow-emerald-950/30',
            self::Violet => 'shadow-violet-950/30',
            self::Amber => 'shadow-amber-950/30',
            self::Pink => 'shadow-pink-950/30',
        };
    }

    public function accent(): string
    {
        return match ($this) {
            self::Red => 'text-red-600 dark:text-red-400',
            self::Blue => 'text-blue-600 dark:text-blue-400',
            self::Emerald => 'text-emerald-600 dark:text-emerald-400',
            self::Violet => 'text-violet-600 dark:text-violet-400',
            self::Amber => 'text-amber-600 dark:text-amber-400',
            self::Pink => 'text-pink-600 dark:text-pink-400',
        };
    }

    public function legend(): string
    {
        return match ($this) {
            self::Red => 'border-red-500 bg-red-50 dark:bg-red-950',
            self::Blue => 'border-blue-500 bg-blue-50 dark:bg-blue-950',
            self::Emerald => 'border-emerald-500 bg-emerald-50 dark:bg-emerald-950',
            self::Violet => 'border-violet-500 bg-violet-50 dark:bg-violet-950',
            self::Amber => 'border-amber-500 bg-amber-50 dark:bg-amber-950',
            self::Pink => 'border-pink-500 bg-pink-50 dark:bg-pink-950',
        };
    }

    public function selectedTicket(): string
    {
        return match ($this) {
            self::Red => 'border-red-400 bg-red-50 text-red-700 ring-2 ring-red-500 ring-offset-1 hover:border-red-500 hover:bg-red-100 dark:border-red-700 dark:bg-red-950 dark:text-red-200 dark:ring-offset-zinc-900',
            self::Blue => 'border-blue-400 bg-blue-50 text-blue-700 ring-2 ring-blue-500 ring-offset-1 hover:border-blue-500 hover:bg-blue-100 dark:border-blue-700 dark:bg-blue-950 dark:text-blue-200 dark:ring-offset-zinc-900',
            self::Emerald => 'border-emerald-400 bg-emerald-50 text-emerald-700 ring-2 ring-emerald-500 ring-offset-1 hover:border-emerald-500 hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-200 dark:ring-offset-zinc-900',
            self::Violet => 'border-violet-400 bg-violet-50 text-violet-700 ring-2 ring-violet-500 ring-offset-1 hover:border-violet-500 hover:bg-violet-100 dark:border-violet-700 dark:bg-violet-950 dark:text-violet-200 dark:ring-offset-zinc-900',
            self::Amber => 'border-amber-400 bg-amber-50 text-amber-700 ring-2 ring-amber-500 ring-offset-1 hover:border-amber-500 hover:bg-amber-100 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-200 dark:ring-offset-zinc-900',
            self::Pink => 'border-pink-400 bg-pink-50 text-pink-700 ring-2 ring-pink-500 ring-offset-1 hover:border-pink-500 hover:bg-pink-100 dark:border-pink-700 dark:bg-pink-950 dark:text-pink-200 dark:ring-offset-zinc-900',
        };
    }

    public function softBadge(): string
    {
        return match ($this) {
            self::Red => 'bg-red-50 text-red-700 ring-red-200 dark:bg-red-950 dark:text-red-200 dark:ring-red-800',
            self::Blue => 'bg-blue-50 text-blue-700 ring-blue-200 dark:bg-blue-950 dark:text-blue-200 dark:ring-blue-800',
            self::Emerald => 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-950 dark:text-emerald-200 dark:ring-emerald-800',
            self::Violet => 'bg-violet-50 text-violet-700 ring-violet-200 dark:bg-violet-950 dark:text-violet-200 dark:ring-violet-800',
            self::Amber => 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-950 dark:text-amber-200 dark:ring-amber-800',
            self::Pink => 'bg-pink-50 text-pink-700 ring-pink-200 dark:bg-pink-950 dark:text-pink-200 dark:ring-pink-800',
        };
    }

    public function cta(): string
    {
        return match ($this) {
            self::Red => 'from-red-600 to-rose-600 shadow-red-600/25 hover:from-red-700 hover:to-rose-700',
            self::Blue => 'from-blue-600 to-indigo-600 shadow-blue-600/25 hover:from-blue-700 hover:to-indigo-700',
            self::Emerald => 'from-emerald-600 to-teal-600 shadow-emerald-600/25 hover:from-emerald-700 hover:to-teal-700',
            self::Violet => 'from-violet-600 to-purple-600 shadow-violet-600/25 hover:from-violet-700 hover:to-purple-700',
            self::Amber => 'from-amber-500 to-orange-600 shadow-amber-600/25 hover:from-amber-600 hover:to-orange-700',
            self::Pink => 'from-pink-600 to-rose-600 shadow-pink-600/25 hover:from-pink-700 hover:to-rose-700',
        };
    }

    public function softButton(): string
    {
        return match ($this) {
            self::Red => 'bg-red-50 text-red-700 ring-red-200 hover:bg-red-100 dark:bg-red-950 dark:text-red-200 dark:ring-red-800 dark:hover:bg-red-900',
            self::Blue => 'bg-blue-50 text-blue-700 ring-blue-200 hover:bg-blue-100 dark:bg-blue-950 dark:text-blue-200 dark:ring-blue-800 dark:hover:bg-blue-900',
            self::Emerald => 'bg-emerald-50 text-emerald-700 ring-emerald-200 hover:bg-emerald-100 dark:bg-emerald-950 dark:text-emerald-200 dark:ring-emerald-800 dark:hover:bg-emerald-900',
            self::Violet => 'bg-violet-50 text-violet-700 ring-violet-200 hover:bg-violet-100 dark:bg-violet-950 dark:text-violet-200 dark:ring-violet-800 dark:hover:bg-violet-900',
            self::Amber => 'bg-amber-50 text-amber-700 ring-amber-200 hover:bg-amber-100 dark:bg-amber-950 dark:text-amber-200 dark:ring-amber-800 dark:hover:bg-amber-900',
            self::Pink => 'bg-pink-50 text-pink-700 ring-pink-200 hover:bg-pink-100 dark:bg-pink-950 dark:text-pink-200 dark:ring-pink-800 dark:hover:bg-pink-900',
        };
    }

    public function iconBox(): string
    {
        return match ($this) {
            self::Red => 'from-red-600 to-rose-600 shadow-red-600/25',
            self::Blue => 'from-blue-600 to-indigo-600 shadow-blue-600/25',
            self::Emerald => 'from-emerald-600 to-teal-600 shadow-emerald-600/25',
            self::Violet => 'from-violet-600 to-purple-600 shadow-violet-600/25',
            self::Amber => 'from-amber-500 to-orange-600 shadow-amber-600/25',
            self::Pink => 'from-pink-600 to-rose-600 shadow-pink-600/25',
        };
    }

    public function softIcon(): string
    {
        return match ($this) {
            self::Red => 'bg-red-50 text-red-600 ring-red-100 dark:bg-red-950 dark:text-red-300 dark:ring-red-900',
            self::Blue => 'bg-blue-50 text-blue-600 ring-blue-100 dark:bg-blue-950 dark:text-blue-300 dark:ring-blue-900',
            self::Emerald => 'bg-emerald-50 text-emerald-600 ring-emerald-100 dark:bg-emerald-950 dark:text-emerald-300 dark:ring-emerald-900',
            self::Violet => 'bg-violet-50 text-violet-600 ring-violet-100 dark:bg-violet-950 dark:text-violet-300 dark:ring-violet-900',
            self::Amber => 'bg-amber-50 text-amber-600 ring-amber-100 dark:bg-amber-950 dark:text-amber-300 dark:ring-amber-900',
            self::Pink => 'bg-pink-50 text-pink-600 ring-pink-100 dark:bg-pink-950 dark:text-pink-300 dark:ring-pink-900',
        };
    }
}
