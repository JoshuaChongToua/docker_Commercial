import { TestBed } from '@angular/core/testing';

import { EditInfosProspectService } from './edit-infos-prospect.service';

describe('EditInfosProspectService', () => {
  let service: EditInfosProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(EditInfosProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
