<{$bootstrap_table|default:''}>

<div class="tinyd-page-header">
    <div>
        <h1 class="tinyd-page-title"><{$module_name|escape}></h1>
        <p class="tinyd-page-desc"><{$module_desc|escape}></p>
    </div>
    <div class="tinyd-header-actions">
        <a class="btn btn-primary" href="?op=submit"><{$smarty.const._TC_ADDCONTENT}></a>
        <a class="btn btn-outline-dark" href="<{$preferences_url|escape}>"><{$smarty.const._MD_A_MYMENU_MYPREFERENCES}></a>
    </div>
</div>

<div class="tinyd-section-header">
    <div class="d-flex align-items-center gap-2">
        <h2 class="tinyd-section-title"><{$smarty.const._TC_CONTENT_LIST}></h2>
        <span class="tinyd-count-badge"><{$row_count_text|escape}></span>
    </div>
    <div class="tinyd-legend">
        <strong><{$smarty.const._TC_TH_VISIBLE}></strong>：<{$smarty.const._TC_VISIBLE}> &nbsp;·&nbsp;
        <strong><{$smarty.const._TC_TH_SUBMENU}></strong>：<{$smarty.const._TC_SUBMENU}>
    </div>
</div>

<{if $row_count == 0}>
    <div class="tinyd-panel text-center py-4">
        <p class="mb-3 text-muted"><{$smarty.const._TC_NO_CONTENT}></p>
        <a class="btn btn-primary" href="?op=submit"><{$smarty.const._TC_ADDCONTENT}></a>
    </div>
<{else}>
    <form action="index.php" name="MainForm" method="post">
        <{$ticket_html}>

        <table class="table table-hover align-middle"
               data-toggle="table"
               data-pagination="true"
               data-page-size="20"
               data-page-list="[10, 20, 50, 100, All]"
               data-search="true"
               data-mobile-responsive="true"
               data-sticky-header="true">
            <caption class="visually-hidden"><{$smarty.const._TC_MD_ADMENU3}></caption>
            <thead>
                <tr>
                    <th scope="col" class="text-end" data-sortable="true"><{$smarty.const._TC_STORYID}></th>
                    <th scope="col" class="text-center" data-sortable="false"><{$smarty.const._TC_HOMEPAGE}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._TC_LINKNAME}></th>
                    <th scope="col" class="text-center" data-sortable="false"><{$smarty.const._TC_LINKID}></th>
                    <th scope="col" class="text-center" data-sortable="false"><{$smarty.const._TC_TH_VISIBLE}></th>
                    <th scope="col" class="text-center" data-sortable="false"><{$smarty.const._TC_TH_SUBMENU}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._TC_CONTENTTYPE}></th>
                    <th scope="col" class="text-center" data-sortable="true"><{$smarty.const._TC_LASTMODIFIED}></th>
                    <th scope="col" class="text-end" data-sortable="false"><{$smarty.const._TC_ACTION}></th>
                </tr>
            </thead>
            <tbody>
                <{foreach from=$rows item=row}>
                    <tr>
                        <td class="text-end text-nowrap"><{$row.id}><input type="hidden" name="id[]" value="<{$row.id}>"></td>
                        <td class="text-center">
                            <input class="form-check-input" type="radio" name="homepage" value="<{$row.id}>" aria-label="<{$smarty.const._TC_HOMEPAGE}> #<{$row.id}>"<{if $row.homepage}> checked="checked"<{/if}>>
                        </td>
                        <td>
                            <a class="fw-medium" href="../index.php?id=<{$row.id}>"><{$row.title}></a>
                        </td>
                        <td class="text-center">
                            <input class="form-control form-control-sm tinyd-weight-input" type="text" name="blockid[<{$row.id}>]" aria-label="<{$smarty.const._TC_LINKID}> #<{$row.id}>" size="3" maxlength="8" value="<{$row.weight}>">
                        </td>
                        <td class="text-center">
                            <input class="form-check-input" type="checkbox" name="visible[<{$row.id}>]" aria-label="<{$smarty.const._TC_TH_VISIBLE}> #<{$row.id}>"<{if $row.visible}> checked="checked"<{/if}>>
                        </td>
                        <td class="text-center">
                            <input class="form-check-input" type="checkbox" name="submenu[<{$row.id}>]" aria-label="<{$smarty.const._TC_TH_SUBMENU}> #<{$row.id}>"<{if $row.submenu}> checked="checked"<{/if}>>
                        </td>
                        <td><span class="tinyd-type-badge"><{$row.content_type}></span></td>
                        <td class="text-center text-nowrap small"><{$row.date}></td>
                        <td class="text-end text-nowrap">
                            <div class="tinyd-action-group">
                                <{if $row.edit_label}>
                                    <a class="btn btn-outline-primary btn-sm" href="index.php?op=<{$row.op_for_edit}>&amp;id=<{$row.id}>" aria-label="<{$row.edit_label}>「<{$row.title}>」"><{$row.edit_label}></a>
                                <{/if}>
                                <a class="btn btn-outline-danger btn-sm" href="index.php?op=delete&amp;id=<{$row.id}>" aria-label="<{$smarty.const._TC_DELETE}>「<{$row.title}>」"><{$smarty.const._TC_DELETE}></a>
                                <{if $has_dest_options}>
                                    <input class="form-check-input ms-1" type="checkbox" name="checked_ids[<{$row.id}>]" aria-label="<{$smarty.const._TC_CHECKED_ITEMS_ARE}> #<{$row.id}>">
                                <{/if}>
                            </div>
                        </td>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>

        <{if $has_dest_options}>
            <div class="tinyd-panel mt-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="tinyd-notice-text" id="tinyd-moveto-hint"><{$smarty.const._TC_SELECT_DEST_HINT}></div>
                <div class="d-inline-flex flex-wrap align-items-center gap-2">
                    <label class="mb-0 fw-medium" for="tinyd-dest-select"><{$smarty.const._TC_CHECKED_ITEMS_ARE}></label>
                    <select class="form-select w-auto" id="tinyd-dest-select" name="dest_tinyd" aria-label="<{$smarty.const._TC_BUTTON_MOVETO}>" onchange="document.MainForm.moveto.disabled=(this.value==='');">
                        <option value="">--</option>
                        <{foreach from=$dest_options item=opt}>
                            <option value="<{$opt.mid}>"><{$opt.name}></option>
                        <{/foreach}>
                    </select>
                    <span class="d-inline-block" title="<{$smarty.const._TC_SELECT_DEST_HINT}>">
                        <input class="btn btn-outline-primary" type="submit" name="moveto" value="<{$smarty.const._TC_BUTTON_MOVETO}>" aria-describedby="tinyd-moveto-hint" disabled="disabled">
                    </span>
                </div>
            </div>
        <{/if}>

        <div class="tinyd-form-actions justify-content-center">
            <input type="hidden" name="op" value="update">
            <input class="btn btn-primary" type="submit" name="submit" value="<{$smarty.const._SUBMIT}>">
            <input class="btn btn-outline-secondary" type="reset" value="<{$smarty.const._TC_RESET}>">
        </div>
    </form>
<{/if}>
