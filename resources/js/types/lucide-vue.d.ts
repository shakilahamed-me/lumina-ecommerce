declare module '@lucide/vue' {
    import { DefineComponent } from 'vue';

    interface IconProps {
        size?: string | number;
        color?: string;
        strokeWidth?: string | number;
        class?: string;
        style?: string | Record<string, string>;
        absoluteStrokeWidth?: boolean;
    }

    type Icon = DefineComponent<IconProps>;

    // Common icons used in this project
    export const AlertTriangle: Icon;
    export const BadgeDollarSign: Icon;
    export const BadgeCheck: Icon;
    export const Banknote: Icon;
    export const Calendar: Icon;
    export const Check: Icon;
    export const CheckCircle: Icon;
    export const ChevronRight: Icon;
    export const Clock: Icon;
    export const Download: Icon;
    export const Edit: Icon;
    export const Eye: Icon;
    export const Heart: Icon;
    export const Infinity: Icon;
    export const Mail: Icon;
    export const MapPin: Icon;
    export const Package: Icon;
    export const Percent: Icon;
    export const Phone: Icon;
    export const PlusCircle: Icon;
    export const Printer: Icon;
    export const RotateCcw: Icon;
    export const ShieldCheck: Icon;
    export const ShoppingCart: Icon;
    export const Tag: Icon;
    export const TrendingUp: Icon;
    export const Trash2: Icon;
    export const Truck: Icon;
    export const User: Icon;
    export const Users: Icon;
    export const XCircle: Icon;

    // Generic export for any other icons
    const _default: Record<string, Icon>;
    export default _default;
}
