// Módulo para a lógica de arrastar e redimensionar com Interact.js
const BCEK_Admin_Interact = {
    init(state, ui) {
        this.state = state;
        this.ui = ui;

        interact('.draggable-field')
            .on('down', (event) => {
                 document.querySelectorAll('.draggable-field').forEach(el => el.classList.remove('is-active'));
                 event.currentTarget.classList.add('is-active');
            })
            .draggable({
                listeners: {
                    move: (event) => this.dragMoveListener(event)
                },
                modifiers: [interact.modifiers.restrictRect({ restriction: 'parent' })]
            })
            .resizable({
                edges: { left: true, right: true, bottom: true, top: true },
                listeners: {
                    move: (event) => this.resizeMoveListener(event)
                },
                inertia: false
            });
    },

    dragMoveListener(event) {
        const target = event.target;
        const id = target.dataset.fieldId;
        const scale = this.state.currentScale;
        if (!scale || scale === 0) return;
        
        const newX = (this.state.fieldsState[id].pos_x || 0) + (event.dx / scale);
        const newY = (this.state.fieldsState[id].pos_y || 0) + (event.dy / scale);

        this.state.fieldsState[id].pos_x = newX;
        this.state.fieldsState[id].pos_y = newY;
        
        target.style.left = `${newX * scale}px`;
        target.style.top = `${newY * scale}px`;
        
        this.ui.drawDebugInfo(id);
    },

    resizeMoveListener(event) {
        const target = event.target;
        const id = target.dataset.fieldId;
        const scale = this.state.currentScale;
        if (!scale || scale === 0) return;

        this.state.fieldsState[id].width = event.rect.width / scale;
        this.state.fieldsState[id].height = event.rect.height / scale;
        this.state.fieldsState[id].pos_x += event.deltaRect.left / scale;
        this.state.fieldsState[id].pos_y += event.deltaRect.top / scale;
        
        this.ui.updateElementFromState(id);
    }
};