(function (blocks, element) {
    var el = element.createElement;
    blocks.registerBlockType('plusmagi/post-archives', {
        title: 'PlusMagi Post Archives',
        icon: 'calendar-alt',
        category: 'widgets',
        edit: function () {
            return el('div', { style: { padding: '20px', border: '2px dashed #ccc', background: '#f9f9f9', textAlign: 'center' } }, [
                el('strong', {}, '📅 PlusMagi Post Archives'),
                el('p', { style: { margin: '5px 0 0', color: '#666', fontSize: '12px' } }, 'Dropdown archives appear here.')
            ]);
        },
        save: function () { return null; }
    });
})(window.wp.blocks, window.wp.element);
