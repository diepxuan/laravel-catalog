<x-ardmkh-list
    module="PO"
    :rows="$rows"
    :create-url="simbaroute('po.dict.ardmkh.create')"
    edit-url="po.dict.ardmkh.edit"
    empty-msg="Không tìm thấy nhà cung cấp nào."
    :show-rename-modal="$showRenameModal ?? false"
    :rename-old-ma="$renameOldMa ?? ''"
    :rename-new-ma="$renameNewMa ?? ''"
    :rename-error="$renameError ?? null"
/>
