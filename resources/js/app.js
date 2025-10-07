import './bootstrap';
import privateChatStore from './stores/privateChatStore';

import Alpine from 'alpinejs';

Alpine.store('privateChat', privateChatStore);

window.Alpine = Alpine;

Alpine.start();
