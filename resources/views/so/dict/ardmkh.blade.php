<x-ardmkh-list
    module="SO"
    :rows="$rows"
    :create-url="simbaroute('so.dict.ardmkh.create')"
    edit-url="so.dict.ardmkh.edit"
    empty-msg="Không tìm thấy khách hàng nào."
    :show-rename-modal="$showRenameModal ?? false"
    :rename-old-ma="$renameOldMa ?? ''"
    :rename-new-ma="$renameNewMa ?? ''"
    :rename-error="$renameError ?? null"
/>
