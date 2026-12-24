/* ---------------------------------
 * Função que faz uma requisição e
 * deleta o card selecionado.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const deleteBoard = async (boardId) => {
  try {
    const response = await api.delete("/boards/" + boardId);
    const data = response.data ?? [];

    if (data.status == 200) {
      return data;
    }

  } catch (error) {
    console.error(error);
    return [];
  }
}

export { deleteBoard };
